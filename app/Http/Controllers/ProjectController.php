<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\TeamMember;
use App\Models\Client;
use App\Models\Progress;
use App\Models\Skill;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProjectController extends Controller
{
    // ==============================================================
    // FUNGSI BANTUAN (HELPERS)
    // ==============================================================

    private function calculateProgress($projectId)
    {
        $project = Project::find($projectId);
        return $project ? $project->calculateProgressPercentage() : 0;
    }

    private function calculateWorkload($memberId)
    {
        $activeTasks = Task::where('id_member', $memberId)
                           ->where('status_task', '!=', 'Done')
                           ->get();
        
        $totalRemainingBobot = 0;
        foreach($activeTasks as $t) {
            $multiplier = match($t->status_task) {
                'Review' => 0.2,      
                'In Progress' => 0.5, 
                'To Do', 'Todo' => 1.0, 
                default => 1.0
            };
            $bobot = $t->bobot ?? 10; 
            $totalRemainingBobot += ($bobot * $multiplier);
        }

        $maxBobot = 40; 
        return min(100, round(($totalRemainingBobot / $maxBobot) * 100));
    }

    private function isTaskLocked($task)
    {
        if ($task->status_task === 'Done' || !$task->prasyarat) {
            return false;
        }

        $prasTask = Task::where('id_project', $task->id_project)
                        ->where('nama_task', $task->prasyarat)
                        ->first();

        return ($prasTask && $prasTask->status_task !== 'Done');
    }


    // ==============================================================
    // FITUR ADMIN: DASHBOARD & PROYEK
    // ==============================================================

    public function dashboard()
    {
        $totalProjects = Project::count();
        $totalTasks = Task::count();
        $totalMembers = TeamMember::count();
        
        $recentTasks = Task::with(['project', 'member'])->latest()->take(5)->get();
        $activeProjects = Project::latest()->take(3)->get();
        
        $assignments = Task::with(['project', 'member'])->latest('created_at')->take(3)->get()->map(function($item) {
            $item->log_type = 'assign'; 
            $item->log_time = $item->created_at;
            return $item;
        });

        $completions = Task::with(['project', 'member'])->where('status_task', 'Done')->latest('updated_at')->take(3)->get()->map(function($item) {
            $item->log_type = 'complete'; 
            $item->log_time = $item->updated_at;
            return $item;
        });

        $recentActivities = $assignments->concat($completions)->sortByDesc('log_time')->take(5);
        $lateTasks = Task::where('deadline', '<', now())->where('status_task', '!=', 'Done')->count();

        foreach($activeProjects as $p) {
            $p->progress = $this->calculateProgress($p->id_project);
        }
        
        return view('admin.dashboard', compact(
            'totalProjects', 'totalTasks', 'totalMembers', 
            'recentTasks', 'activeProjects', 'recentActivities', 'lateTasks'
        ));
    }

    public function indexProject()
    {
        $projects = Project::all();
        $clients = Client::all(); 
        
        foreach($projects as $p) {
            $p->progress = $this->calculateProgress($p->id_project);
            $p->total_dibayar = $p->totalPaidAmount();
            $p->sisa_tagihan = $p->remainingAmount();
            $p->payment_percent = $p->paymentPercentage();
        }
        
        $totalProjects = $projects->count();
        $doneProjects = $projects->where('status', 'Done')->count(); 
        $activeProjects = $projects->where('status', '!=', 'Done')->count();
        
        return view('admin.projects', compact('projects', 'clients', 'totalProjects', 'doneProjects', 'activeProjects'));
    }

    public function storeProject(Request $request)
    {
        $request->validate([
            'nama_project' => 'required|string|max:150',
            'deadline' => 'required|date',
            'nama_client' => 'required|string|max:100',
            'email_client' => 'nullable|email|max:100',
            'no_telepon_client' => 'nullable|string|max:20',
            'password_client' => 'nullable|min:6',
            'harga' => 'nullable|numeric|min:0',
        ]);

        $clientEmail = $request->email_client ? strtolower(trim($request->email_client)) : null;

        $clientName = trim($request->nama_client);
        $client = Client::where('nama_client', $clientName)->first();

        if (!$client && $clientEmail) {
            $client = Client::where('email', $clientEmail)->first();
        }

        if (!$client) {
            $client = Client::create([
                'nama_client' => $clientName,
                'email' => $clientEmail,
                'no_telepon' => $request->no_telepon_client,
                'alamat' => $request->alamat_client,
                'password' => $request->filled('password_client') ? bcrypt($request->password_client) : null,
            ]);
        } else {
            if ($clientEmail && !$client->email) {
                $client->email = $clientEmail;
            }
            if ($request->filled('password_client')) {
                $client->password = bcrypt($request->password_client);
            }
            if ($request->filled('no_telepon_client') && !$client->no_telepon) {
                $client->no_telepon = $request->no_telepon_client;
            }
            if ($request->filled('alamat_client') && !$client->alamat) {
                $client->alamat = $request->alamat_client;
            }
            $client->save();
        }

        $projectData = [
            'id_admin' => Auth::guard('admin')->user()->id_admin ?? 1,
            'id_client' => $client->id_client,
            'nama_project' => trim($request->nama_project),
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => now()->toDateString(),
            'deadline' => $request->deadline,
            'status' => 'Pending',
        ];

        if (Schema::hasColumn('projects', 'harga')) {
            $projectData['harga'] = $request->harga ?? 0;
        }

        Project::create($projectData);

        return redirect()->route('admin.projects')->with('success', 'Proyek dan Client berhasil ditambahkan!');
    }

    public function destroyProject($id)
    {
        $project = Project::findOrFail($id);
        $id_client = $project->id_client;

        Task::where('id_project', $id)->delete();
        Progress::where('id_project', $id)->delete();
        Transaction::where('id_project', $id)->delete();
        $project->delete();

        $cekProyekLain = Project::where('id_client', $id_client)->count();
        if ($cekProyekLain == 0) {
            Client::where('id_client', $id_client)->delete();
        }

        return redirect()->route('admin.projects')->with('success', 'Proyek, tugas, dan Client terkait berhasil dihapus!');
    }

    public function updateProject(Request $request, $id)
    {
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'harga' => 'nullable|numeric|min:0',
        ], [
            'nama_project.required' => 'Nama proyek tidak boleh kosong.',
            'nama_project.max'      => 'Nama proyek maksimal 255 karakter.',
        ]);

        $project = Project::findOrFail($id);
        $project->nama_project = trim($request->nama_project);
        if ($request->has('harga') && Schema::hasColumn('projects', 'harga')) {
            $project->harga = $request->harga ?? 0;
        }
        $project->save();

        return redirect()->route('admin.projects')->with('success', 'Data proyek berhasil diperbarui!');
    }


    // ==============================================================
    // FITUR ADMIN: CLIENT, TUGAS, TIM & LAPORAN
    // ==============================================================

    public function indexClient()
    {
        $clients = Client::all();
        $totalClients = $clients->count();

        foreach($clients as $c) {
            $c->total_projects = Project::where('id_client', $c->id_client)->count();
            $firstProject = Project::where('id_client', $c->id_client)->orderBy('tanggal_mulai', 'asc')->first();
            $c->tanggal_mesen = $firstProject ? $firstProject->tanggal_mulai : null;
        }

        return view('admin.clients', compact('clients', 'totalClients'));
    }

    public function destroyClient($id)
    {
        $client = Client::findOrFail($id);
        $projectCount = Project::where('id_client', $id)->count();
        
        if ($projectCount > 0) {
            return redirect()->back()->with('error', 'Client ini masih memiliki proyek yang terdaftar. Silakan cek terlebih dahulu di menu Daftar Proyek sebelum menghapus client.');
        }

        $client->delete();
        return redirect()->back()->with('success', 'Data Client berhasil dihapus!');
    }

    public function updateClient(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $request->merge(['email' => $request->email ? strtolower(trim($request->email)) : null]);

        $request->validate([
            'nama_client' => 'required|string|max:100',
            'email' => 'nullable|email|max:100|unique:clients,email,' . $client->id_client . ',id_client',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'password' => 'nullable|min:6',
        ]);

        $client->nama_client = trim($request->nama_client);
        $client->email = $request->email;
        $client->no_telepon = $request->no_telepon;
        $client->alamat = $request->alamat;

        if ($request->filled('password')) {
            $client->password = bcrypt($request->password);
        }

        $client->save();

        return redirect()->route('admin.clients')->with('success', 'Data Client berhasil diperbarui!');
    }

    public function indexTask()
    {
        $tasks = Task::with(['project', 'member'])->get();
        $projects = Project::all();
        $members = TeamMember::with('skills')->get();

        foreach ($members as $m) {
            $m->workload = $this->calculateWorkload($m->id_member);
            $m->skill = $m->skills->pluck('nama_skill')->implode(', ');
        }

        return view('admin.tasks', compact('tasks', 'projects', 'members'));
    }

    public function storeTask(Request $request)
    {
        $request->validate([
            'id_project' => 'required|exists:projects,id_project',
            'id_member' => 'required|exists:team_members,id_member',
            'nama_task' => 'required|string|max:150',
            'prasyarat' => 'nullable|string|max:255',
        ]);

        $project = Project::findOrFail($request->id_project);

        Task::create([
            'id_project' => $request->id_project,
            'id_member' => $request->id_member,
            'nama_task' => trim($request->nama_task),
            'deadline' => $project->deadline,
            'status_task' => 'To Do',
            'bobot' => 10,
            'prasyarat' => $request->prasyarat,
        ]);

        return redirect()->route('admin.all-tasks')->with('success', 'Tugas berhasil di-assign!');
    }

    public function allTasks()
    {
        $tasks = Task::with(['project', 'member'])->latest()->get();
        $members = TeamMember::all();
        $projects = Project::all();
        return view('admin.all-tasks', compact('tasks', 'members', 'projects'));
    }

    public function updateTask(Request $request, $id)
    {
        $request->validate([
            'id_member' => 'required|exists:team_members,id_member',
            'nama_task' => 'required|string|max:150',
            'status_task' => 'required|string|in:To Do,In Progress,Review,Done',
            'bobot' => 'nullable|numeric|min:1|max:100',
            'deadline' => 'nullable|date',
            'prasyarat' => 'nullable|string|max:255',
        ]);

        $task = Task::findOrFail($id);
        $task->id_member = $request->id_member;
        $task->nama_task = trim($request->nama_task);
        $task->status_task = $request->status_task;
        $task->bobot = $request->bobot ?? 10;
        $task->deadline = $request->deadline;
        $task->prasyarat = $request->prasyarat;
        $task->save();

        if ($task->project) {
            $progress = $this->calculateProgress($task->id_project);
            $task->project->status = ($progress == 100) ? 'Done' : 'On Progress';
            $task->project->save();
        }

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroyTask($id)
    {
        $task = Task::findOrFail($id);
        $project = $task->project;
        $task->delete();

        if ($project) {
            $remainingTasks = Task::where('id_project', $project->id_project)->count();
            if ($remainingTasks === 0) {
                $project->status = 'Pending';
            } else {
                $progress = $this->calculateProgress($project->id_project);
                $project->status = ($progress == 100) ? 'Done' : 'On Progress';
            }
            $project->save();
        }

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    public function indexTeam()
    {
        $members = TeamMember::with('skills')->get();

        foreach ($members as $m) {
            $m->workload = $this->calculateWorkload($m->id_member);
        }

        return view('admin.team', compact('members'));
    }

    public function storeTeamMember(Request $request)
    {
        $request->merge(['email' => strtolower(trim($request->email ?? ''))]);

        $request->validate([
            'nama_member' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:team_members,email',
            'posisi' => 'required|string|max:100',
            'password' => 'required|min:6',
            'nama_skill' => 'nullable|string|max:100',
        ]);

        $member = TeamMember::create([
            'nama_member' => trim($request->nama_member),
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'posisi' => $request->posisi,
            'status' => 'Aktif',
        ]);

        $rawSkills = $request->filled('nama_skill') ? $request->nama_skill : $request->posisi;
        $skillList = array_values(array_unique(array_filter(array_map('trim', explode(',', $rawSkills)))));
        if (empty($skillList)) {
            $skillList = [$request->posisi];
        }

        foreach ($skillList as $skillName) {
            Skill::create([
                'id_member' => $member->id_member,
                'nama_skill' => $skillName,
                'deskripsi' => 'Keahlian: ' . $skillName,
            ]);
        }

        return redirect()->route('admin.team')->with('success', 'Anggota tim berhasil ditambahkan!');
    }

    public function updateTeamMember(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);
        $request->merge(['email' => strtolower(trim($request->email ?? ''))]);

        $request->validate([
            'nama_member' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:team_members,email,' . $member->id_member . ',id_member',
            'posisi' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
            'password' => 'nullable|min:6',
            'nama_skill' => 'nullable|string|max:100',
        ]);

        $member->nama_member = trim($request->nama_member);
        $member->email = $request->email;
        $member->posisi = $request->posisi;
        $member->status = $request->status;

        if ($request->filled('password')) {
            $member->password = bcrypt($request->password);
        }

        $member->save();

        $rawSkills = $request->filled('nama_skill') ? $request->nama_skill : $request->posisi;
        $skillList = array_values(array_unique(array_filter(array_map('trim', explode(',', $rawSkills)))));
        if (empty($skillList)) {
            $skillList = [$request->posisi];
        }

        Skill::where('id_member', $member->id_member)->delete();
        foreach ($skillList as $skillName) {
            Skill::create([
                'id_member' => $member->id_member,
                'nama_skill' => $skillName,
                'deskripsi' => 'Keahlian: ' . $skillName,
            ]);
        }

        return redirect()->route('admin.team')->with('success', 'Data anggota tim berhasil diperbarui!');
    }

    public function destroyTeamMember($id)
    {
        $member = TeamMember::findOrFail($id);
        $activeTasks = Task::where('id_member', $id)->where('status_task', '!=', 'Done')->count();

        if ($activeTasks > 0) {
            return redirect()->back()->with('error', 'Anggota ini masih memiliki tugas yang belum selesai. Alihkan atau selesaikan tugasnya terlebih dahulu.');
        }

        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            Storage::disk('public')->delete($member->foto);
        }

        Skill::where('id_member', $id)->delete();
        $member->delete();

        return redirect()->route('admin.team')->with('success', 'Anggota tim berhasil dihapus!');
    }

    public function indexReport()
    {
        $totalProjects = Project::count();
        $doneProjects = Project::where('status', 'Done')->count();
        $onProgressProjects = Project::where('status', '!=', 'Done')->count();
        
        $totalTasks = Task::count();
        $doneTasks = Task::where('status_task', 'Done')->count();
        $reviewTasks = Task::where('status_task', 'Review')->count();
        $inProgressTasks = Task::where('status_task', 'In Progress')->count();
        $todoTasks = Task::whereIn('status_task', ['To Do', 'Todo'])->count();

        $totalPendapatan = Transaction::where('status_pembayaran', 'Lunas')->sum('jumlah_bayar');
        $totalPendingBilling = Transaction::where('status_pembayaran', 'Pending')->sum('jumlah_bayar');
        $totalInvoices = Transaction::count();
        $paidInvoices = Transaction::where('status_pembayaran', 'Lunas')->count();

        $projectSummaries = Project::with(['client', 'tasks', 'transactions'])->latest()->get()->map(function($proj) {
            $proj->progress = $proj->calculateProgressPercentage();
            $proj->total_lunas = $proj->totalPaidAmount();
            $proj->sisa_tagihan = $proj->remainingAmount();
            return $proj;
        });

        $teamPerformance = TeamMember::all()->map(function($member) {
            $member->total_tasks = Task::where('id_member', $member->id_member)->count();
            $member->done_tasks = Task::where('id_member', $member->id_member)->where('status_task', 'Done')->count();
            $member->pending_tasks = $member->total_tasks - $member->done_tasks;
            
            $member->completion_rate = $member->total_tasks > 0 
                ? round(($member->done_tasks / $member->total_tasks) * 100) 
                : 0;
                
            return $member;
        })->sortByDesc('done_tasks');

        return view('admin.reports', compact(
            'totalProjects', 'doneProjects', 'onProgressProjects',
            'totalTasks', 'doneTasks', 'reviewTasks', 'inProgressTasks', 'todoTasks',
            'totalPendapatan', 'totalPendingBilling', 'totalInvoices', 'paidInvoices',
            'projectSummaries', 'teamPerformance'
        ));
    }


    // ==============================================================
    // FITUR MEMBER: TUGAS, PROYEK, REKAN TIM
    // ==============================================================

    public function memberTasks()
    {
        $memberId = Auth::guard('member')->user()->id_member; 
        $myTasks = Task::where('id_member', $memberId)->get();

        $totalTasks = $myTasks->count();
        $doneTasks = $myTasks->where('status_task', 'Done')->count();
        $pendingTasks = $totalTasks - $doneTasks;
        $overdueTasks = Task::where('id_member', $memberId)
                            ->where('deadline', '<', now())
                            ->where('status_task', '!=', 'Done')
                            ->count();

        $myProjectIds = Task::where('id_member', $memberId)->pluck('id_project')->unique();
        
        $recentActivities = Task::with(['member', 'project'])
            ->whereIn('id_project', $myProjectIds)
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'myTasks', 'totalTasks', 'doneTasks', 'pendingTasks', 'overdueTasks', 'recentActivities'
        ));
    }

    public function memberProjects()
    {
        $memberId = Auth::guard('member')->user()->id_member;

        $projectIds = Task::where('id_member', $memberId)->pluck('id_project')->unique();

        $projects = Project::whereIn('id_project', $projectIds)->get();

        foreach ($projects as $p) {
            $p->progress = $this->calculateProgress($p->id_project);

            $p->my_total_tasks = Task::where('id_project', $p->id_project)
                ->where('id_member', $memberId)
                ->count();

            $p->my_done_tasks = Task::where('id_project', $p->id_project)
                ->where('id_member', $memberId)
                ->where('status_task', 'Done')
                ->count();

            $p->team_members = Task::with('member')
                ->where('id_project', $p->id_project)
                ->get()
                ->pluck('member')
                ->filter()
                ->unique('id_member')
                ->values();
        }

        return view('member.projects', compact('projects'));
    }
    
    public function memberTeam()
    {
        $members = TeamMember::all();
        
        foreach($members as $m) {
            $m->workload = $this->calculateWorkload($m->id_member);
        }

        return view('member.team', compact('members'));
    }

    // ==============================================================
    // UPDATE STATUS (FORM & KANBAN)
    // ==============================================================

    public function updateTaskStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:To Do,In Progress,Review,Done',
        ]);

        $task = Task::findOrFail($id);

        if ($task->id_member !== Auth::guard('member')->user()->id_member) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }

        if ($this->isTaskLocked($task)) {
            return redirect()->back()->with('error', 'Gagal! Selesaikan prasyarat tugas ini terlebih dahulu.');
        }

        $task->status_task = $request->status;
        $task->save();

        $project = $task->project;
        if ($project) {
            $progress = $this->calculateProgress($project->id_project);
            $project->status = ($progress == 100) ? 'Done' : 'On Progress';
            $project->save();

            Progress::create([
                'id_project' => $project->id_project,
                'tanggal_update' => now()->toDateString(),
                'persentase' => $progress,
                'keterangan' => 'Update dari Member (Form): ' . $task->nama_task,
                'status_progress' => 'Approved'
            ]);
        }

        return redirect()->back()->with('success', 'Status tugas berhasil diupdate!');
    }

    public function updateKanbanStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:To Do,In Progress,Review,Done',
        ]);

        try {
            $task = Task::find($id);
            
            if (!$task) {
                return response()->json(['success' => false, 'message' => 'Tugas tidak ditemukan.'], 404);
            }

            if ($task->id_member !== Auth::guard('member')->user()->id_member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengubah tugas ini.'
                ], 403);
            }

            if ($this->isTaskLocked($task)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Tugas ini masih terkunci! Selesaikan prasyaratnya terlebih dahulu.'
                ], 403);
            }

            DB::beginTransaction();

            $task->status_task = $request->status; 
            $task->save();

            $project = $task->project;
            if ($project) {
                $progress = $this->calculateProgress($project->id_project);
                $project->status = ($progress == 100) ? 'Done' : 'On Progress';
                $project->save();

                Progress::create([
                    'id_project' => $project->id_project,
                    'tanggal_update' => now()->toDateString(),
                    'persentase' => $progress,
                    'keterangan' => 'Update dari Member (Kanban): ' . $task->nama_task,
                    'status_progress' => 'Approved'
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui.']);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error Kanban Update: ' . $e->getMessage());

            return response()->json([
                'success' => false, 
                'message' => 'Server Error: ' . $e->getMessage() 
            ], 500);
        }
    }

    public function memberCalendar()
    {
        $memberId = Auth::guard('member')->user()->id_member;
        $myTasks = Task::where('id_member', $memberId)->get();

        $events = $myTasks->map(function($task) {
            return [
                'title' => $task->nama_task,
                'start' => $task->deadline,
                'backgroundColor' => $task->status_task == 'Done' ? '#4ade80' : '#ff6b00',
                'borderColor' => $task->status_task == 'Done' ? '#4ade80' : '#ff6b00',
                'textColor' => '#000'
            ];
        });

        return view('member.calendar', compact('events'));
    }

    public function memberPerformance()
    {
        $member = TeamMember::with('skills')->findOrFail(Auth::guard('member')->user()->id_member);
        $tasks = Task::with('project')->where('id_member', $member->id_member)->latest('updated_at')->get();

        $totalTasks = $tasks->count();
        $doneTasks = $tasks->where('status_task', 'Done')->count();
        $activeTasks = $tasks->where('status_task', '!=', 'Done')->count();
        $overdueTasks = $tasks->filter(function ($t) {
            return $t->deadline && \Carbon\Carbon::parse($t->deadline)->endOfDay()->isPast() && $t->status_task !== 'Done';
        })->count();
        $completionRate = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;

        return view('member.performance', compact(
            'member', 'tasks', 'totalTasks', 'doneTasks', 'activeTasks', 'overdueTasks', 'completionRate'
        ));
    }
    

    // ==============================================================
    // FITUR BERSAMA: PROFIL (ADMIN & MEMBER)
    // ==============================================================

    public function editProfile()
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $role = 'admin';
        } else {
            $user = Auth::guard('member')->user();
            $role = 'member';
        }

        return view('profile', compact('user', 'role'));
    }

    public function updateProfile(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $table = 'admins';
            $id_col = 'id_admin';
            $name_col = 'nama';
        } else {
            $user = Auth::guard('member')->user();
            $table = 'team_members';
            $id_col = 'id_member';
            $name_col = 'nama_member';
        }

        $request->merge(['email' => strtolower(trim($request->email ?? ''))]);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:'.$table.',email,'.$user->$id_col.','.$id_col,
            'password' => 'nullable|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user->$name_col = $request->nama;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path = $request->file('foto')->store('profile_photos', 'public');
            $user->foto = $path;
        }

        $user->save();

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard')->with('success', 'Profil berhasil diperbarui!');
        } else {
            return redirect()->route('member.dashboard')->with('success', 'Profil berhasil diperbarui!');
        }
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
        } else {
            $user = Auth::guard('member')->user();
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path = $request->file('foto')->store('profile_photos', 'public');
            $user->foto = $path;
            $user->save();
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}