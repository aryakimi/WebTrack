@extends('layouts.app')
@section('title', 'Tagihan Saya')

@section('content')
<section class="page active">
    @if($errors->any())
        <div style="background:rgba(var(--danger-rgb),0.1); border:1px solid rgba(var(--danger-rgb),0.3); border-left:4px solid var(--danger); color:var(--text); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div style="margin-bottom:20px;">
        <h1>Tagihan Pembayaran</h1>
        <p class="subtitle" style="margin:0;">Lihat rincian invoice proyek Anda, lakukan pembayaran ke rekening tujuan, lalu unggah bukti transfer.</p>
    </div>

    <!-- RINGKASAN TAGIHAN -->
    <div class="grid stats" style="grid-template-columns: repeat(3, 1fr); margin-top:0; margin-bottom:22px;">
        <div class="card">
            <div class="stat-top">
                Sudah Lunas
                <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);">
                    <i data-lucide="check-circle-2" style="width:16px; height:16px;"></i>
                </span>
            </div>
            <div class="stat-num" style="font-size:21px; color:var(--success);">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
            <div class="stat-note">Pembayaran terverifikasi admin</div>
        </div>
        <div class="card">
            <div class="stat-top">
                Total Tagihan Pending
                <span class="stat-icon">
                    <i data-lucide="wallet" style="width:16px; height:16px;"></i>
                </span>
            </div>
            <div class="stat-num" style="font-size:21px; color:var(--primary);">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</div>
            <div class="stat-note">Total nominal menunggu pelunasan</div>
        </div>
        <div class="card">
            <div class="stat-top">
                Perlu Upload Bukti
                <span class="stat-icon" style="color:#60a5fa; background:rgba(96,165,250,0.12); border-color:rgba(96,165,250,0.28);">
                    <i data-lucide="upload" style="width:16px; height:16px;"></i>
                </span>
            </div>
            <div class="stat-num" style="font-size:21px; color:#60a5fa;">{{ $perluUpload }}</div>
            <div class="stat-note">Invoice yang belum ada bukti transfer</div>
        </div>
    </div>

    <!-- INFORMASI TUJUAN PEMBAYARAN -->
    <div class="card" style="padding:18px 22px; margin-bottom:18px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:12px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="stat-icon" style="width:30px; height:30px;">
                    <i data-lucide="landmark" style="width:15px; height:15px;"></i>
                </span>
                <div>
                    <b style="font-size:13px; color:var(--text);">Tujuan Pembayaran Resmi WebTrack</b>
                    <div class="muted">Transfer sesuai nominal invoice, lalu klik tombol "Bayar / Upload Bukti".</div>
                </div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:10px;">
            <div style="padding:12px 14px; border-radius:10px; background:var(--surface); border:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:10px;">
                <div>
                    <div style="font-size:10px; font-weight:700; color:var(--muted);">BANK BCA · a.n. WebTrack Studio</div>
                    <b style="font-size:14px; color:var(--text);" id="rekBca">1234567890</b>
                </div>
                <button type="button" class="btn secondary" style="font-size:10px; padding:6px 10px;" onclick="salinTeks('1234567890', this)">Salin</button>
            </div>

            <div style="padding:12px 14px; border-radius:10px; background:var(--surface); border:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:10px;">
                <div>
                    <div style="font-size:10px; font-weight:700; color:var(--muted);">BANK MANDIRI · a.n. WebTrack Studio</div>
                    <b style="font-size:14px; color:var(--text);" id="rekMandiri">9876543210123</b>
                </div>
                <button type="button" class="btn secondary" style="font-size:10px; padding:6px 10px;" onclick="salinTeks('9876543210123', this)">Salin</button>
            </div>

            <div style="padding:12px 14px; border-radius:10px; background:var(--surface); border:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; gap:10px;">
                <div>
                    <div style="font-size:10px; font-weight:700; color:var(--muted);">E-WALLET / DANA / OVO / GOPAY</div>
                    <b style="font-size:14px; color:var(--text);">0812-3456-7890</b>
                </div>
                <button type="button" class="btn secondary" style="font-size:10px; padding:6px 10px;" onclick="salinTeks('081234567890', this)">Salin</button>
            </div>
        </div>
    </div>

    <!-- DAFTAR KARTU INVOICE CLIENT -->
    <div style="display:flex; flex-direction:column; gap:12px;">
        @forelse($invoices as $inv)
        @php
            $statusLabel = $inv->displayStatusLabel();
            $statusStyle = match(true) {
                $inv->status_pembayaran === 'Lunas' => 'color:var(--success); background:rgba(var(--success-rgb),0.14); border:1px solid rgba(var(--success-rgb),0.3);',
                $inv->status_pembayaran === 'Gagal' => 'color:var(--danger); background:rgba(var(--danger-rgb),0.14); border:1px solid rgba(var(--danger-rgb),0.3);',
                $inv->status_pembayaran === 'Pending' && !empty($inv->bukti_pembayaran) => 'color:#60a5fa; background:rgba(96,165,250,0.14); border:1px solid rgba(96,165,250,0.35);',
                default => 'color:var(--primary); background:rgba(var(--primary-rgb),0.12); border:1px solid rgba(var(--primary-rgb),0.28);',
            };
            $buktiUrl = $inv->bukti_pembayaran ? asset('storage/' . $inv->bukti_pembayaran) : '';
        @endphp
        <div class="card" style="padding:18px 22px;">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap;">
                <div style="flex:1; min-width:250px;">
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:6px;">
                        <span style="font-size:12px; font-weight:800; color:var(--primary);">{{ $inv->kode_transaksi }}</span>
                        <span style="font-size:10px; font-weight:700; background:var(--surface); border:1px solid var(--line); padding:2px 8px; border-radius:6px;">
                            {{ $inv->keterangan ?: 'Tagihan Proyek' }}
                        </span>
                        <span class="muted">· {{ \Carbon\Carbon::parse($inv->tanggal_transaksi)->format('d M Y') }} · {{ $inv->metode_pembayaran ?? '-' }}</span>
                    </div>

                    <b style="font-size:15px; color:var(--text);">{{ $inv->project->nama_project ?? '-' }}</b>
                    @if($inv->project)
                        <div class="muted" style="margin-top:4px;">Progres Pengerjaan: <b style="color:var(--text);">{{ $inv->project->calculateProgressPercentage() }}%</b></div>
                    @endif

                    @if($inv->status_pembayaran === 'Gagal')
                        <div style="margin-top:8px; font-size:11px; color:var(--danger);">
                            Bukti pembayaran sebelumnya ditolak. Silakan unggah ulang bukti transfer yang sesuai.
                        </div>
                    @elseif($inv->status_pembayaran === 'Pending' && $inv->bukti_pembayaran)
                        <div style="margin-top:8px; font-size:11px; color:#60a5fa;">
                            Bukti transfer sudah diterima sistem dan sedang dicek oleh Admin.
                        </div>
                    @endif
                </div>

                <div style="display:flex; flex-direction:column; align-items:flex-end; gap:10px;">
                    <div style="text-align:right;">
                        <div style="font-family:'Manrope',sans-serif; font-size:20px; font-weight:800; color:var(--text);">
                            Rp {{ number_format($inv->jumlah_bayar, 0, ',', '.') }}
                        </div>
                        <span class="pill" style="{{ $statusStyle }} display:inline-block; margin-top:6px; padding:4px 10px;">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; justify-content:flex-end;">
                        @if($inv->bukti_pembayaran)
                            <a href="{{ $buktiUrl }}" target="_blank" class="btn secondary" style="font-size:11px; padding:7px 11px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                                <i data-lucide="image" style="width:14px; height:14px;"></i> Lihat Bukti
                            </a>
                        @endif

                        @if($inv->status_pembayaran !== 'Lunas')
                            <button type="button"
                                    class="btn"
                                    style="font-size:11px; padding:7px 12px; display:inline-flex; align-items:center; gap:6px;"
                                    data-action="{{ route('client.invoices.upload', $inv->id_transaction) }}"
                                    data-kode="{{ $inv->kode_transaksi }}"
                                    data-project="{{ $inv->project->nama_project ?? '-' }}"
                                    data-jumlah="Rp {{ number_format($inv->jumlah_bayar, 0, ',', '.') }}"
                                    data-metode="{{ $inv->metode_pembayaran ?? 'Transfer Bank' }}"
                                    onclick="bukaModalBayar(this)">
                                <i data-lucide="upload" style="width:14px; height:14px;"></i>
                                {{ ($inv->bukti_pembayaran || $inv->status_pembayaran === 'Gagal') ? 'Upload Ulang Bukti' : 'Bayar / Upload Bukti' }}
                            </button>
                        @endif

                        @if($inv->status_pembayaran === 'Lunas')
                            <a href="{{ route('client.invoices.receipt', $inv->id_transaction) }}" class="btn secondary" style="font-size:11px; padding:7px 11px; text-decoration:none; display:inline-flex; align-items:center; gap:6px; color:var(--success); border-color:rgba(var(--success-rgb),0.35); background:rgba(var(--success-rgb),0.08);">
                                <i data-lucide="receipt" style="width:14px; height:14px;"></i> Cetak Struk
                            </a>
                        @endif

                        <a href="{{ route('client.invoices.print', $inv->id_transaction) }}" class="btn secondary" style="font-size:11px; padding:7px 11px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                            <i data-lucide="printer" style="width:14px; height:14px;"></i> Cetak Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="card empty" style="padding:40px; text-align:center;">Belum ada tagihan.</div>
        @endforelse
    </div>

    <!-- MODAL BAYAR & UPLOAD BUKTI -->
    <div id="modalBayar" onclick="if(event.target === this) tutupModalBayar()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter:blur(5px); overflow-y:auto;">
        <div class="card" style="max-width:480px; margin:40px auto; padding:28px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:16px;">
                <div>
                    <span id="bayarKode" style="font-size:12px; font-weight:800; color:var(--primary);"></span>
                    <h3 id="bayarProject" style="margin:4px 0 0; color:var(--text); font-size:17px;"></h3>
                </div>
                <button type="button" onclick="tutupModalBayar()" class="btn secondary" style="padding:6px 10px; font-size:11px;">Tutup</button>
            </div>

            <div style="padding:14px; border-radius:10px; background:var(--surface); border:1px solid var(--line); margin-bottom:18px;">
                <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:6px;">
                    <span class="muted">Nominal yang harus dibayar</span>
                    <b id="bayarJumlah" style="font-size:15px; color:var(--primary);"></b>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:11px;">
                    <span class="muted">Metode dipilih</span>
                    <b id="bayarMetode" style="color:var(--text);"></b>
                </div>
                <div style="height:1px; background:var(--line); margin:10px 0;"></div>
                <div class="muted" style="line-height:1.6;">
                    Transfer ke <b>BCA 1234567890</b> / <b>Mandiri 9876543210123</b> (a.n. WebTrack Studio) atau <b>E-Wallet 0812-3456-7890</b>, lalu unggah foto bukti transfer di bawah ini.
                </div>
            </div>

            <form id="formUploadBukti" method="POST" action="#" enctype="multipart/form-data" class="form-grid">
                @csrf
                <div class="field full">
                    <label>Foto Bukti Pembayaran (JPG / PNG, maks. 2MB)</label>
                    <input type="file" name="bukti_pembayaran" id="inputBuktiBayar" accept="image/*" required onchange="previewBukti(event)">
                </div>

                <div id="previewBuktiWrap" class="field full" style="display:none; text-align:center; padding:10px; border:1px dashed var(--line); border-radius:10px;">
                    <img id="previewBuktiImg" src="" alt="Preview Bukti" style="max-width:100%; max-height:220px; border-radius:8px; object-fit:contain;">
                </div>

                <div class="field full" style="display:flex; gap:10px; margin-top:6px;">
                    <button type="submit" class="btn" style="flex:1;">Kirim Bukti Pembayaran</button>
                    <button type="button" class="btn light" style="flex:1;" onclick="tutupModalBayar()">Batal</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    function salinTeks(teks, btn) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(teks).then(() => {
                const asal = btn.textContent;
                btn.textContent = 'Tersalin';
                setTimeout(() => { btn.textContent = asal; }, 1500);
            });
        }
    }

    function bukaModalBayar(btn) {
        const d = btn.dataset;
        document.getElementById('formUploadBukti').action = d.action;
        document.getElementById('bayarKode').textContent = d.kode;
        document.getElementById('bayarProject').textContent = d.project;
        document.getElementById('bayarJumlah').textContent = d.jumlah;
        document.getElementById('bayarMetode').textContent = d.metode;

        document.getElementById('inputBuktiBayar').value = '';
        document.getElementById('previewBuktiWrap').style.display = 'none';
        document.getElementById('previewBuktiImg').src = '';

        document.getElementById('modalBayar').style.display = 'block';
    }

    function tutupModalBayar() {
        document.getElementById('modalBayar').style.display = 'none';
    }

    function previewBukti(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function () {
            document.getElementById('previewBuktiImg').src = reader.result;
            document.getElementById('previewBuktiWrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalBayar();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modalBayar');
        if (modal) document.body.appendChild(modal);
    });
</script>
@endsection
