@extends('layouts.app')
@section('title', 'Bantuan & Kontak')

@section('content')
<section class="page active">
    <div style="margin-bottom:24px;">
        <h1>Bantuan &amp; Kontak Admin</h1>
        <p class="subtitle" style="margin:0;">Panduan penggunaan portal Client dan informasi kontak tim pengelola WebTrack.</p>
    </div>

    <div class="grid two" style="align-items:start;">
        <!-- PANDUAN ALUR CLIENT -->
        <div class="card">
            <div class="section-head">
                <h3>Alur Proyek &amp; Pembayaran</h3>
                <span class="pill">Panduan Singkat</span>
            </div>

            <div style="display:flex; flex-direction:column; gap:14px; font-size:12px;">
                <div style="display:flex; gap:12px; align-items:flex-start; padding-bottom:12px; border-bottom:1px solid var(--line);">
                    <span class="stat-icon" style="width:28px; height:28px; flex-shrink:0;">1</span>
                    <div>
                        <b style="color:var(--text); display:block; margin-bottom:3px;">Pantau Progres Proyek</b>
                        <span class="muted">Buka menu <b>Proyek Saya</b> lalu klik <b>Lihat Progres</b> untuk memantau riwayat pengerjaan terbaru dari tim.</span>
                    </div>
                </div>

                <div style="display:flex; gap:12px; align-items:flex-start; padding-bottom:12px; border-bottom:1px solid var(--line);">
                    <span class="stat-icon" style="width:28px; height:28px; flex-shrink:0;">2</span>
                    <div>
                        <b style="color:var(--text); display:block; margin-bottom:3px;">Bayar &amp; Upload Bukti Transfer</b>
                        <span class="muted">Buka menu <b>Tagihan Saya</b>, transfer sesuai nominal ke rekening resmi, lalu klik <b>Bayar / Upload Bukti</b>.</span>
                    </div>
                </div>

                <div style="display:flex; gap:12px; align-items:flex-start;">
                    <span class="stat-icon" style="width:28px; height:28px; flex-shrink:0;">3</span>
                    <div>
                        <b style="color:var(--text); display:block; margin-bottom:3px;">Verifikasi &amp; Cetak Struk</b>
                        <span class="muted">Setelah Admin mengonfirmasi pembayaran menjadi <b>Lunas</b>, Anda dapat mencetak <b>Invoice</b> maupun <b>Struk Pembayaran</b>.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KONTAK ADMIN -->
        <div class="card">
            <div class="section-head">
                <h3>Hubungi Administrator</h3>
                <span class="pill">Support</span>
            </div>

            <div style="display:flex; flex-direction:column; gap:12px;">
                @forelse($admins as $adm)
                <div style="padding:14px; border-radius:10px; background:var(--surface); border:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                    <div>
                        <b style="font-size:13px; color:var(--text); display:block;">{{ $adm->nama }}</b>
                        <span class="muted">{{ $adm->email }}</span>
                    </div>
                    <a href="mailto:{{ $adm->email }}?subject=Bantuan%20Proyek%20WebTrack" class="btn secondary" style="font-size:11px; padding:7px 12px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                        <i data-lucide="mail" style="width:14px; height:14px;"></i> Kirim Email
                    </a>
                </div>
                @empty
                <div class="muted">Kontak admin belum tersedia.</div>
                @endforelse

                <div style="padding:12px 14px; border-radius:10px; border:1px dashed var(--line); font-size:11px; color:var(--muted); line-height:1.6;">
                    Jam operasional dukungan: Senin – Jumat, 09.00 – 17.00 WIB. Jika mengalami kendala upload bukti atau butuh revisi proyek, silakan kirim email dengan menyertakan kode invoice Anda.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
