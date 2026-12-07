@extends('layouts.app')
@section('title', 'Kinerja Saya')

@section('content')
<section class="page active">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1>Kinerja &amp; Skill Saya</h1>
            <p class="subtitle" style="margin:0;">Ringkasan pencapaian tugas, tingkat penyelesaian, dan keahlian Anda di WebTrack.</p>
        </div>
        <a href="{{ route('member.dashboard') }}" class="btn secondary" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
            <i data-lucide="kanban" style="width:15px; height:15px;"></i> Buka Kanban
        </a>
    </div>

    <!-- STATISTIK KINERJA -->
    <div class="grid stats" style="margin-top:0; margin-bottom:22px;">
        <div class="card">
            <div class="stat-top">Total Tugas <span class="stat-icon"><i data-lucide="layers" style="width:16px; height:16px;"></i></span></div>
            <div class="stat-num" style="font-size:22px;">{{ $totalTasks }}</div>
            <div class="stat-note">Semua tugas yang diterima</div>
        </div>
        <div class="card">
            <div class="stat-top">Selesai (Done) <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);"><i data-lucide="check-circle-2" style="width:16px; height:16px;"></i></span></div>
            <div class="stat-num" style="font-size:22px; color:var(--success);">{{ $doneTasks }}</div>
            <div class="stat-note">Tugas terselesaikan</div>
        </div>
        <div class="card">
            <div class="stat-top">Tingkat Penyelesaian <span class="stat-icon" style="color:#60a5fa; background:rgba(96,165,250,0.12); border-color:rgba(96,165,250,0.28);"><i data-lucide="award" style="width:16px; height:16px;"></i></span></div>
            <div class="stat-num" style="font-size:22px; color:#60a5fa;">{{ $completionRate }}%</div>
            <div class="stat-note">Dari total {{ $totalTasks }} tugas</div>
        </div>
        <div class="card">
            <div class="stat-top">Terlambat <span class="stat-icon" style="color:var(--danger); background:rgba(var(--danger-rgb),0.12); border-color:rgba(var(--danger-rgb),0.28);"><i data-lucide="alert-circle" style="width:16px; height:16px;"></i></span></div>
            <div class="stat-num" style="font-size:22px; color:var(--danger);">{{ $overdueTasks }}</div>
            <div class="stat-note">Perlu segera diselesaikan</div>
        </div>
    </div>

    <!-- SKILL TERDAFTAR -->
    <div class="card" style="margin-bottom:22px;">
        <div class="section-head" style="margin-bottom:12px;">
            <h3>Keahlian / Skill Terdaftar</h3>
            <span class="pill">{{ $member->posisi }}</span>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @forelse($member->skills as $sk)
                <span class="pill" style="padding:5px 12px; font-size:11px;">{{ $sk->nama_skill }}</span>
            @empty
                <span class="muted">Belum ada skill tambahan yang terdaftar. Hubungi Admin untuk memperbarui daftar skill Anda.</span>
            @endforelse
        </div>
    </div>

    <!-- ARSIP & RIWAYAT TUGAS -->
    <div class="table-wrap">
        <div style="padding: 16px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-bottom:1px solid var(--line);">
            <h3 style="margin:0; font-size:15px;">Riwayat Seluruh Tugas</h3>
            <select id="filterPerfStatus" onchange="filterPerfTasks()" style="padding:7px 12px; border:1px solid var(--line); border-radius:8px; font-size:12px; background:var(--input-bg); color:var(--input-text);">
                <option value="all">Semua Status</option>
                <option value="Done">Done</option>
                <option value="Review">Review</option>
                <option value="In Progress">In Progress</option>
                <option value="To Do">To Do</option>
            </select>
        </div>

        <table style="margin-top:0;">
            <thead>
                <tr>
                    <th style="padding:14px 20px;">Nama Tugas</th>
                    <th style="padding:14px 20px;">Proyek</th>
                    <th style="padding:14px 20px;">Bobot</th>
                    <th style="padding:14px 20px;">Deadline</th>
                    <th style="padding:14px 20px;">Status</th>
                </tr>
            </thead>
            <tbody id="perfTaskTable">
                @forelse($tasks as $t)
                <tr data-status="{{ $t->status_task }}">
                    <td style="padding:14px 20px;">
                        <b style="font-size:13px; color:var(--text);">{{ $t->nama_task }}</b>
                    </td>
                    <td style="padding:14px 20px;">
                        <span class="muted">{{ $t->project->nama_project ?? '-' }}</span>
                    </td>
                    <td style="padding:14px 20px;">
                        <span style="font-size:12px; color:var(--text);">{{ (int) ($t->bobot ?? 10) }}</span>
                    </td>
                    <td style="padding:14px 20px;">
                        <span class="muted" style="display:inline-flex; align-items:center; gap:5px;">
                            <i data-lucide="calendar" style="width:12px; height:12px;"></i>
                            {{ $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('d M Y') : '-' }}
                        </span>
                    </td>
                    <td style="padding:14px 20px;">
                        @if($t->status_task == 'Done')
                            <span class="status done">Done</span>
                        @elseif($t->status_task == 'Review')
                            <span class="status review">Review</span>
                        @elseif($t->status_task == 'In Progress')
                            <span class="status progress">In Progress</span>
                        @else
                            <span class="status">To Do</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px; color:var(--muted);">Belum ada tugas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<script>
    function filterPerfTasks() {
        const val = document.getElementById('filterPerfStatus').value;
        document.querySelectorAll('#perfTaskTable tr[data-status]').forEach(row => {
            row.style.display = (val === 'all' || row.dataset.status === val) ? '' : 'none';
        });
    }
</script>
@endsection
