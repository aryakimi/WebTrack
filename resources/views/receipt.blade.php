@extends('layouts.app')
@section('title', 'Struk Pembayaran ' . $transaction->kode_transaksi)

@section('content')
<style>
    @media print {
        .sidebar, .topbar, .no-print { display: none !important; }
        body { background: white !important; color: black !important; background-image: none !important; }
        .main { margin: 0 !important; padding: 0 !important; }
        .content { padding: 0 !important; }
        .receipt-card { border: 1px dashed #999 !important; background: white !important; box-shadow: none !important; color: black !important; }
        .receipt-card * { color: black !important; border-color: #bbb !important; }
    }
</style>

<section class="page active">
    <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; max-width:460px; margin-left:auto; margin-right:auto; gap:10px;">
        <a href="{{ $backUrl }}" class="btn secondary" style="text-decoration:none;">&larr; Kembali</a>
        <button class="btn" onclick="window.print()" style="display:inline-flex; align-items:center; gap:8px;">
            <i data-lucide="printer" style="width:16px; height:16px;"></i> Cetak Struk
        </button>
    </div>

    @php
        $proj = $transaction->project;
        $isLunas = $transaction->status_pembayaran === 'Lunas';
        $receiptCode = 'STR-' . str_replace('INV-', '', $transaction->kode_transaksi);
    @endphp

    <div class="card receipt-card" style="max-width:460px; margin:0 auto; padding:28px 26px;">
        <!-- HEADER STRUK -->
        <div style="text-align:center; padding-bottom:18px; border-bottom:1px dashed var(--line);">
            <div style="font-family:'Manrope',sans-serif; font-size:22px; font-weight:800; color:var(--text);">
                WebTrack<span style="color:var(--primary);">.</span>
            </div>
            <div class="muted" style="margin-top:3px;">STRUK BUKTI PEMBAYARAN</div>
            <div style="margin-top:10px;">
                <span class="pill" style="padding:4px 12px; {{ $isLunas ? 'color:var(--success); background:rgba(var(--success-rgb),0.14); border-color:rgba(var(--success-rgb),0.3);' : '' }}">
                    {{ $isLunas ? 'LUNAS / TERVERIFIKASI' : strtoupper($transaction->displayStatusLabel()) }}
                </span>
            </div>
        </div>

        <!-- DETAIL TRANSAKSI -->
        <div style="padding:16px 0; border-bottom:1px dashed var(--line); display:flex; flex-direction:column; gap:9px; font-size:12px;">
            <div style="display:flex; justify-content:space-between; gap:12px;">
                <span class="muted">No. Struk</span>
                <b style="color:var(--text);">{{ $receiptCode }}</b>
            </div>
            <div style="display:flex; justify-content:space-between; gap:12px;">
                <span class="muted">Ref. Invoice</span>
                <b style="color:var(--primary);">{{ $transaction->kode_transaksi }}</b>
            </div>
            <div style="display:flex; justify-content:space-between; gap:12px;">
                <span class="muted">Tanggal Bayar</span>
                <span style="color:var(--text);">{{ \Carbon\Carbon::parse($transaction->tanggal_transaksi)->format('d M Y') }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; gap:12px;">
                <span class="muted">Metode</span>
                <span style="color:var(--text);">{{ $transaction->metode_pembayaran ?? '-' }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; gap:12px;">
                <span class="muted">Client</span>
                <b style="color:var(--text); text-align:right;">{{ $transaction->client->nama_client ?? '-' }}</b>
            </div>
        </div>

        <!-- ITEM PEMBAYARAN -->
        <div style="padding:16px 0; border-bottom:1px dashed var(--line); font-size:12px;">
            <div class="muted" style="margin-bottom:6px;">Untuk Pembayaran</div>
            <b style="font-size:14px; color:var(--text); display:block;">{{ $proj->nama_project ?? '-' }}</b>
            <div class="muted" style="margin-top:3px;">{{ $transaction->keterangan ?: 'Pembayaran Termin Proyek' }}</div>
        </div>

        <!-- TOTAL NOMINAL -->
        <div style="padding:18px 0; border-bottom:1px dashed var(--line);">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-size:12px; font-weight:700; color:var(--muted);">TOTAL DIBAYAR</span>
                <b style="font-family:'Manrope',sans-serif; font-size:22px; color:{{ $isLunas ? 'var(--success)' : 'var(--text)' }};">
                    Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}
                </b>
            </div>

            @if($proj && ($proj->harga ?? 0) > 0)
            <div style="margin-top:12px; padding-top:10px; border-top:1px solid var(--line); display:flex; flex-direction:column; gap:5px; font-size:11px;">
                <div style="display:flex; justify-content:space-between;">
                    <span class="muted">Nilai Kontrak</span>
                    <span>Rp {{ number_format($proj->harga, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span class="muted">Sisa Tagihan Kontrak</span>
                    <b style="color:{{ $proj->remainingAmount() > 0 ? 'var(--primary)' : 'var(--success)' }};">
                        {{ $proj->remainingAmount() > 0 ? 'Rp ' . number_format($proj->remainingAmount(), 0, ',', '.') : 'Lunas' }}
                    </b>
                </div>
            </div>
            @endif
        </div>

        <!-- FOOTER -->
        <div style="padding-top:16px; text-align:center; font-size:11px; color:var(--muted); line-height:1.6;">
            Simpan struk ini sebagai bukti pembayaran yang sah.<br>
            Dicetak pada {{ now()->format('d M Y H:i') }}
        </div>
    </div>
</section>
@endsection
