@extends('layouts.app')
@section('title', 'Proyek Saya')

@section('content')
<section class="page active">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1>Proyek Saya</h1>
            <p class="subtitle" style="margin:0;">Pantau perkembangan pengerjaan proyek website dan status pembayaran Anda.</p>
        </div>
        @if(($unpaidCount ?? 0) > 0)
            <a href="{{ route('client.invoices') }}" class="btn" style="text-decoration:none;">
                {{ $unpaidCount }} Tagihan Menunggu Pembayaran &rarr;
            </a>
        @endif
    </div>

    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        @forelse($projects as $proj)
        <div class="card" style="display:flex; flex-direction:column; gap:14px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px;">
                <div>
                    <b style="font-size:15px; color:var(--text);">{{ $proj->nama_project }}</b>
                    <div class="muted" style="margin-top:4px;">
                        Deadline: {{ $proj->deadline ? \Carbon\Carbon::parse($proj->deadline)->format('d M Y') : '-' }}
                    </div>
                </div>
                <span class="pill" style="background:{{ $proj->status == 'Done' ? 'rgba(var(--success-rgb),0.15)' : 'rgba(var(--primary-rgb),0.1)' }}; color:{{ $proj->status == 'Done' ? 'var(--success)' : 'var(--primary)' }}; border-color:{{ $proj->status == 'Done' ? 'rgba(var(--success-rgb),0.3)' : 'rgba(var(--primary-rgb),0.2)' }};">
                    {{ $proj->status }}
                </span>
            </div>

            @if($proj->deskripsi)
                <p style="font-size:12px; color:var(--muted); line-height:1.5; margin:0;">
                    {{ Str::limit($proj->deskripsi, 90) }}
                </p>
            @endif

            <div>
                <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--muted); margin-bottom:5px;">
                    <span>Progres Pengerjaan</span>
                    <b style="color:var(--text);">{{ $proj->progress_percent }}%</b>
                </div>
                <div class="bar" style="margin-top:0;">
                    <i style="width:{{ $proj->progress_percent }}%; background:{{ $proj->progress_percent == 100 ? 'var(--success)' : 'var(--primary)' }};"></i>
                </div>
            </div>

            @if(($proj->harga ?? 0) > 0)
            <div style="padding:12px; border-radius:10px; background:var(--surface); border:1px solid var(--line);">
                <div style="display:flex; justify-content:space-between; font-size:11px; margin-bottom:5px;">
                    <span class="muted">Pembayaran ({{ $proj->payment_percent }}%)</span>
                    <b style="color:var(--success);">Rp {{ number_format($proj->total_lunas, 0, ',', '.') }} / Rp {{ number_format($proj->harga, 0, ',', '.') }}</b>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:11px;">
                    <span class="muted">Sisa Kontrak</span>
                    <b style="color:{{ $proj->sisa_tagihan > 0 ? 'var(--primary)' : 'var(--success)' }};">
                        {{ $proj->sisa_tagihan > 0 ? 'Rp ' . number_format($proj->sisa_tagihan, 0, ',', '.') : 'Lunas' }}
                    </b>
                </div>
            </div>
            @endif

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto; padding-top:6px;">
                <a href="{{ route('client.project.detail', $proj->id_project) }}" style="color:var(--primary); text-decoration:none; font-weight:700; font-size:12px;">
                    Lihat Progres &rarr;
                </a>
                <a href="{{ route('client.invoices') }}" style="color:var(--muted); text-decoration:none; font-size:11px;">
                    Lihat Tagihan
                </a>
            </div>
        </div>
        @empty
        <div class="card" style="grid-column:1 / -1; text-align:center; padding:40px; color:var(--muted);">
            Belum ada proyek yang ditugaskan kepada Anda.
        </div>
        @endforelse
    </div>
</section>
@endsection
