@extends('layouts.app')
@section('title', 'Detail Proyek')

@section('content')
<section class="page active">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1>Detail Proyek: {{ $project->nama_project }}</h1>
            <p class="subtitle" style="margin:0;">
                Status: <b>{{ $project->status }}</b> ·
                Deadline: {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : '-' }}
            </p>
        </div>
        <a href="{{ route('client.dashboard') }}" class="btn secondary" style="text-decoration:none;">&larr; Kembali</a>
    </div>

    <!-- RINGKASAN PROGRES & PEMBAYARAN -->
    <div class="grid stats" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 20px;">
        <div class="card" style="padding:16px; border-left: 4px solid var(--primary);">
            <div class="stat-top">Progres Pengerjaan</div>
            <div class="stat-num" style="font-size:22px; color:var(--primary);">{{ $project->progress_percent }}%</div>
            <div class="bar" style="margin-top:8px;">
                <i style="width:{{ $project->progress_percent }}%; background:{{ $project->progress_percent == 100 ? 'var(--success)' : 'var(--primary)' }};"></i>
            </div>
        </div>
        <div class="card" style="padding:16px; border-left: 4px solid rgb(var(--success-rgb));">
            <div class="stat-top">Total Sudah Dibayar</div>
            <div class="stat-num" style="font-size:20px; color:var(--success);">Rp {{ number_format($project->total_lunas, 0, ',', '.') }}</div>
            @if(($project->harga ?? 0) > 0)
                <div class="stat-note">Dari kontrak Rp {{ number_format($project->harga, 0, ',', '.') }}</div>
            @endif
        </div>
        <div class="card" style="padding:16px; border-left: 4px solid var(--muted);">
            <div class="stat-top">Sisa Tagihan Kontrak</div>
            <div class="stat-num" style="font-size:20px;">
                {{ ($project->harga ?? 0) > 0 ? 'Rp ' . number_format($project->sisa_tagihan, 0, ',', '.') : '-' }}
            </div>
            <div class="stat-note"><a href="{{ route('client.invoices') }}" style="color:var(--primary); text-decoration:none;">Buka halaman tagihan &rarr;</a></div>
        </div>
    </div>

    @if($project->deskripsi)
        <div class="card" style="margin-bottom: 20px; padding: 20px;">
            <h3 style="font-size:15px; margin-bottom:8px;">Deskripsi Proyek</h3>
            <p style="color: var(--muted); font-size:12px; line-height: 1.6; margin:0;">{{ $project->deskripsi }}</p>
        </div>
    @endif

    <div class="card" style="padding: 20px;">
        <h3 style="font-size:15px;">Riwayat Progres Tim</h3>
        <ul style="margin-top: 15px; border-left: 2px solid var(--primary); padding-left: 20px; list-style:none;">
            @forelse($progressHistory as $hist)
                <li style="margin-bottom: 15px;">
                    <span style="font-size: 11px; color: var(--muted);">{{ \Carbon\Carbon::parse($hist->tanggal_update)->format('d M Y') }}</span><br>
                    <b style="font-size:12px; color:var(--text);">{{ $hist->keterangan }}</b>
                    <span class="pill" style="margin-left:6px; padding:2px 8px;">{{ $hist->persentase }}%</span>
                </li>
            @empty
                <li style="font-size:12px; color:var(--muted);">Belum ada update progress dari tim.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
