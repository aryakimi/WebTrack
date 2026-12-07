<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\Task;
use App\Models\Progress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function dashboard()
    {
        $clientId = Auth::guard('client')->user()->id_client;
        $projects = Project::with(['tasks', 'transactions'])->where('id_client', $clientId)->get();

        foreach ($projects as $p) {
            $p->progress_percent = $p->calculateProgressPercentage();
            $p->total_lunas = $p->totalPaidAmount();
            $p->sisa_tagihan = $p->remainingAmount();
            $p->payment_percent = $p->paymentPercentage();
        }

        $unpaidCount = Transaction::where('id_client', $clientId)
            ->where('status_pembayaran', 'Pending')
            ->whereNull('bukti_pembayaran')
            ->count();

        return view('client.dashboard', compact('projects', 'unpaidCount'));
    }

    public function showProject($id)
    {
        $clientId = Auth::guard('client')->user()->id_client;
        $project = Project::with(['tasks', 'transactions'])->where('id_project', $id)->where('id_client', $clientId)->firstOrFail();
        $project->progress_percent = $project->calculateProgressPercentage();
        $project->total_lunas = $project->totalPaidAmount();
        $project->sisa_tagihan = $project->remainingAmount();
        $progressHistory = Progress::where('id_project', $id)->latest()->get();

        return view('client.project_detail', compact('project', 'progressHistory'));
    }

    public function invoices()
    {
        $clientId = Auth::guard('client')->user()->id_client;
        $invoices = Transaction::with('project.tasks')->where('id_client', $clientId)->latest()->get();

        $totalLunas = $invoices->where('status_pembayaran', 'Lunas')->sum('jumlah_bayar');
        $totalBelumLunas = $invoices->where('status_pembayaran', 'Pending')->sum('jumlah_bayar');
        $perluUpload = $invoices->where('status_pembayaran', 'Pending')->whereNull('bukti_pembayaran')->count();

        return view('client.invoices', compact('invoices', 'totalLunas', 'totalBelumLunas', 'perluUpload'));
    }

    public function printInvoice($id)
    {
        $clientId = Auth::guard('client')->user()->id_client;
        $transaction = Transaction::with(['project.tasks', 'project.transactions', 'client'])->findOrFail($id);

        if ($transaction->id_client !== $clientId) {
            abort(403, 'Akses ditolak.');
        }

        $backUrl = route('client.invoices');

        return view('invoice', compact('transaction', 'backUrl'));
    }

    public function printReceipt($id)
    {
        $clientId = Auth::guard('client')->user()->id_client;
        $transaction = Transaction::with(['project.tasks', 'project.transactions', 'client'])->findOrFail($id);

        if ($transaction->id_client !== $clientId) {
            abort(403, 'Akses ditolak.');
        }

        $backUrl = route('client.invoices');

        return view('receipt', compact('transaction', 'backUrl'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $transaction = Transaction::findOrFail($id);

        if ($transaction->id_client !== Auth::guard('client')->user()->id_client) {
            abort(403, 'Akses ditolak.');
        }

        if ($transaction->status_pembayaran === 'Lunas') {
            return redirect()->back()->with('error', 'Invoice ini sudah lunas.');
        }

        if ($request->hasFile('bukti_pembayaran')) {
            if ($transaction->bukti_pembayaran && Storage::disk('public')->exists($transaction->bukti_pembayaran)) {
                Storage::disk('public')->delete($transaction->bukti_pembayaran);
            }
            $path = $request->file('bukti_pembayaran')->store('bukti_transaksi', 'public');
            $transaction->bukti_pembayaran = $path;
            $transaction->status_pembayaran = 'Pending';
            $transaction->save();
        }

        return redirect()->back()->with('success', 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.');
    }

    public function editProfile()
    {
        $user = Auth::guard('client')->user();
        $role = 'client';

        return view('profile', compact('user', 'role'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('client')->user();
        $request->merge(['email' => strtolower(trim($request->email ?? ''))]);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:clients,email,' . $user->id_client . ',id_client',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'password' => 'nullable|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user->nama_client = trim($request->nama);
        $user->email = $request->email;
        $user->no_telepon = $request->no_telepon;
        $user->alamat = $request->alamat;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('foto')) {
            if (!Schema::hasColumn('clients', 'foto')) {
                return redirect()->back()->with('error', 'Kolom foto belum ada di database. Silakan jalankan php artisan migrate terlebih dahulu.');
            }
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path = $request->file('foto')->store('profile_photos', 'public');
            $user->foto = $path;
        }

        $user->save();

        return redirect()->route('client.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }

    public function help()
    {
        $admins = Admin::select('nama', 'email')->get();
        return view('client.help', compact('admins'));
    }
}