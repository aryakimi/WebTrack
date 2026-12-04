@extends('layouts.app')
@section('title', 'Invoice ' . $transaction->kode_transaksi)

@section('content')
<style>
    @media print {
        .sidebar, .topbar, .no-print { display: none !important; }
        body { background: white !important; color: black !important; background-image: none !important; }
        .main { margin: 0 !important; padding: 0 !important; }
        .content { padding: 0 !important; }
        .card { border: 1px solid #ccc !important; background: white !important; box-shadow: none !important; color: black !important; }
        .invoice-card h1, .invoice-card h2, .invoice-card h3, .invoice-card b, .invoice-card span, .invoice-card p, .invoice-card td, .invoice-card th { color: black !important; }
        .pill { border: 1px solid #000 !important; color: black !important; background: transparent !important; }
    }
</style>

<section class="page active">
    <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <a href="{{ $backUrl }}" class="btn secondary" style="text-decoration:none;">&larr; Kembali</a>
        <button class="btn" onclick="window.print()" style="display:flex; align-items:center; gap:8px;">
            <i data-lucide="printer" style="width:16px;"></i> Cetak / Simpan PDF
        </button>
    </div>

    @php
        $statusLabel = $transaction->displayStatusLabel();
        $proj = $transaction->project;
    @endphp

    <div class="card invoice-card" style="max-width: 760px; margin: 0 auto; padding: 34px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; padding-bottom:20px; border-bottom:1px solid var(--line); gap:16px; flex-wrap:wrap;">
            <div>
                <div style="font-family:'Manrope',sans-serif; font-size:24px; font-weight:800; color:var(--text);">
                    WebTrack<span style="color:var(--primary);">.</span>
                </div>
                <div class="muted" style="margin-top:4px;">Workspace Manajemen Proyek Website</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:11px; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Invoice</div>
                <h2 style="margin:4px 0 8px; color:var(--primary); font-size:20px;">{{ $transaction->kode_transaksi }}</h2>
                <span class="pill">{{ strtoupper($statusLabel) }}</span>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin:24px 0;">
            <div>
                <div class="muted" style="margin-bottom:6px;">Ditagihkan Kepada</div>
                <b style="font-size:14px; color:var(--text); display:block;">{{ $transaction->client->nama_client ?? '-' }}</b>
                @if($transaction->client?->email)
                    <div class="muted" style="margin-top:3px;">{{ $transaction->client->email }}</div>
                @endif
                @if($transaction->client?->no_telepon)
                    <div class="muted" style="margin-top:2px;">{{ $transaction->client->no_telepon }}</div>
                @endif
                @if($transaction->client?->alamat)
                    <div class="muted" style="margin-top:2px;">{{ $transaction->client->alamat }}</div>
                @endif
            </div>
            <div style="text-align:right;">
                <div class="muted" style="margin-bottom:6px;">Detail Transaksi</div>
                <div style="font-size:12px; color:var(--text);">Tanggal: <b>{{ \Carbon\Carbon::parse($transaction->tanggal_transaksi)->format('d M Y') }}</b></div>
                <div style="font-size:12px; color:var(--text); margin-top:4px;">Metode: <b>{{ $transaction->metode_pembayaran ?? '-' }}</b></div>
                @if($proj)
                    <div style="font-size:12px; color:var(--text); margin-top:4px;">Progres Proyek: <b>{{ $proj->calculateProgressPercentage() }}%</b></div>
                @endif
            </div>
        </div>

        <div class="table-wrap" style="margin:20px 0;">
            <table style="min-width:100%;">
                <thead>
                    <tr>
                        <th style="padding:12px 16px;">Proyek</th>
                        <th style="padding:12px 16px;">Keterangan Termin</th>
                        <th style="padding:12px 16px; text-align:right;">Jumlah Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding:14px 16px;">
                            <b style="font-size:12px; color:var(--text);">{{ $proj->nama_project ?? '-' }}</b>
                        </td>
                        <td style="padding:14px 16px;">
                            <span style="font-size:12px; color:var(--muted);">{{ $transaction->keterangan ?: 'Pembayaran Proyek Website' }}</span>
                        </td>
                        <td style="padding:14px 16px; text-align:right;">
                            <b style="font-size:13px; color:var(--text);">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</b>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($proj && ($proj->harga ?? 0) > 0)
        <div style="display:flex; justify-content:flex-end; margin-top:16px;">
            <div style="width:280px; font-size:12px; display:flex; flex-direction:column; gap:6px;">
                <div style="display:flex; justify-content:space-between;">
                    <span class="muted">Nilai Kontrak Proyek</span>
                    <b>Rp {{ number_format($proj->harga, 0, ',', '.') }}</b>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span class="muted">Total Sudah Lunas</span>
                    <b style="color:var(--success);">Rp {{ number_format($proj->totalPaidAmount(), 0, ',', '.') }}</b>
                </div>
                <div style="display:flex; justify-content:space-between; padding-top:6px; border-top:1px solid var(--line);">
                    <span class="muted">Sisa Tagihan Kontrak</span>
                    <b style="color:var(--primary);">Rp {{ number_format($proj->remainingAmount(), 0, ',', '.') }}</b>
                </div>
            </div>
        </div>
        @endif

        <div style="margin-top:28px; padding-top:16px; border-top:1px solid var(--line); font-size:11px; color:var(--muted); text-align:center;">
            Terima kasih telah mempercayakan pengembangan proyek Anda kepada WebTrack.
        </div>
    </div>
</section>
@endsection
