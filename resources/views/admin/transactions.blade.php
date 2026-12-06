@extends('layouts.app')
@section('title', 'Transaksi & Billing')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<section class="page active">

  @if($errors->any())
      <div style="background:rgba(var(--danger-rgb),0.1); border:1px solid rgba(var(--danger-rgb),0.3); border-left:4px solid var(--danger); color:var(--text); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12px;">
          {{ $errors->first() }}
      </div>
  @endif

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
      <div>
          <h1>Transaksi &amp; Billing</h1>
          <p class="subtitle" style="margin:0;">Kelola invoice termin proyek, verifikasi bukti pembayaran client, dan pantau pendapatan.</p>
      </div>
      <button class="btn" onclick="document.getElementById('formTambahTransaksi').style.display='block'" style="display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="plus" style="width:16px; height:16px;"></i> Buat Invoice
      </button>
  </div>

  <!-- KOTAK STATISTIK (SERAGAM DENGAN DASHBOARD ADMIN) -->
  @php
      $lunasCount = $transactions->where('status_pembayaran', 'Lunas')->count();
      $gagalCount = $transactions->where('status_pembayaran', 'Gagal')->count();
  @endphp
  <div class="grid stats" style="margin-top:0; margin-bottom:22px;">
      <div class="card">
          <div class="stat-top">
              Total Pendapatan
              <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);">
                  <i data-lucide="wallet" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:var(--success);">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
          <div class="stat-note"><span class="green">●</span> Dari {{ $lunasCount }} invoice lunas</div>
      </div>

      <div class="card">
          <div class="stat-top">
              Perlu Verifikasi
              <span class="stat-icon" style="color:#60a5fa; background:rgba(96,165,250,0.12); border-color:rgba(96,165,250,0.28);">
                  <i data-lucide="shield-check" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:#60a5fa;">{{ $menungguVerifikasi }}</div>
          <div class="stat-note">Client sudah upload bukti bayar</div>
      </div>

      <div class="card">
          <div class="stat-top">
              Belum Dibayar
              <span class="stat-icon">
                  <i data-lucide="clock" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:var(--primary);">{{ $belumDibayar }}</div>
          <div class="stat-note"><span class="orange">●</span> Menunggu transfer client</div>
      </div>

      <div class="card">
          <div class="stat-top">
              Total Invoice
              <span class="stat-icon" style="color:var(--text); background:var(--surface); border-color:var(--line);">
                  <i data-lucide="receipt" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px;">{{ $transactions->count() }}</div>
          <div class="stat-note">Seluruh riwayat tagihan proyek</div>
      </div>
  </div>

  <!-- FILTER TAB & PENCARIAN (RINGAN TANPA BOX BERAT) -->
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
      <div class="trx-tabs" id="trxTabs">
          <button type="button" class="trx-tab active" data-filter="all" onclick="setTrxFilter('all', this)">
              Semua <span class="trx-tab-count">{{ $transactions->count() }}</span>
          </button>
          <button type="button" class="trx-tab" data-filter="verify" onclick="setTrxFilter('verify', this)">
              Perlu Verifikasi <span class="trx-tab-count">{{ $menungguVerifikasi }}</span>
          </button>
          <button type="button" class="trx-tab" data-filter="unpaid" onclick="setTrxFilter('unpaid', this)">
              Belum Bayar <span class="trx-tab-count">{{ $belumDibayar }}</span>
          </button>
          <button type="button" class="trx-tab" data-filter="paid" onclick="setTrxFilter('paid', this)">
              Lunas <span class="trx-tab-count">{{ $lunasCount }}</span>
          </button>
          <button type="button" class="trx-tab" data-filter="failed" onclick="setTrxFilter('failed', this)">
              Gagal <span class="trx-tab-count">{{ $gagalCount }}</span>
          </button>
      </div>

      <div style="position:relative;">
          <input type="text"
                 id="searchTransaction"
                 onkeyup="applyTransactionFilters()"
                 placeholder="Cari invoice, proyek, atau client..."
                 style="padding:8px 12px 8px 34px; border:1px solid var(--line); border-radius:10px; font-size:12px; width:245px; background:var(--input-bg); color:var(--input-text); outline:none;">
          <i data-lucide="search" style="width:14px; height:14px; position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--muted);"></i>
      </div>
  </div>

  <!-- DAFTAR KARTU INVOICE -->
  <div class="trx-list" id="transactionList">
      @forelse($transactions as $trx)
      @php
          $proj = $trx->project;
          $projProgress = $proj ? $proj->calculateProgressPercentage() : 0;
          $statusLabel = $trx->displayStatusLabel();
          $filterKey = match(true) {
              $trx->status_pembayaran === 'Lunas' => 'paid',
              $trx->status_pembayaran === 'Gagal' => 'failed',
              $trx->status_pembayaran === 'Pending' && !empty($trx->bukti_pembayaran) => 'verify',
              default => 'unpaid',
          };
          $statusStyle = match($filterKey) {
              'paid' => 'color:var(--success); background:rgba(var(--success-rgb),0.14); border:1px solid rgba(var(--success-rgb),0.3);',
              'failed' => 'color:var(--danger); background:rgba(var(--danger-rgb),0.14); border:1px solid rgba(var(--danger-rgb),0.3);',
              'verify' => 'color:#60a5fa; background:rgba(96,165,250,0.14); border:1px solid rgba(96,165,250,0.35);',
              default => 'color:var(--primary); background:rgba(var(--primary-rgb),0.12); border:1px solid rgba(var(--primary-rgb),0.28);',
          };
          $buktiUrl = $trx->bukti_pembayaran ? asset('storage/' . $trx->bukti_pembayaran) : '';
          $searchIndex = strtolower(
              ($trx->kode_transaksi ?? '') . ' ' .
              ($proj->nama_project ?? '') . ' ' .
              ($trx->client->nama_client ?? '') . ' ' .
              ($trx->keterangan ?? '')
          );
      @endphp

      <div class="card trx-card" data-status="{{ $filterKey }}" data-search="{{ $searchIndex }}">
          <!-- BARIS ATAS: IDENTITAS & NOMINAL + STATUS -->
          <div class="trx-top-row">
              <div style="min-width:0;">
                  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:6px;">
                      <span class="trx-code">{{ $trx->kode_transaksi }}</span>
                      <span class="trx-meta-chip">{{ $trx->keterangan ?: 'Tagihan Proyek' }}</span>
                  </div>
                  <div style="display:flex; align-items:baseline; gap:8px; flex-wrap:wrap;">
                      <b style="font-size:15px; color:var(--text);">{{ $proj->nama_project ?? '-' }}</b>
                      <span class="muted">· {{ $trx->client->nama_client ?? '-' }}</span>
                  </div>
              </div>

              <div class="trx-amount-group">
                  <div style="font-family:'Manrope',sans-serif; font-size:19px; font-weight:800; color:var(--text);">
                      Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}
                  </div>
                  <span class="pill" style="{{ $statusStyle }} padding:4px 11px;">
                      {{ $statusLabel }}
                  </span>
              </div>
          </div>

          <!-- BARIS BAWAH: PROGRES + TANGGAL DI KIRI, AKSI RINGKAS DI KANAN -->
          <div class="trx-bottom-row">
              <div class="trx-meta-row">
                  <div style="display:flex; align-items:center; gap:8px; min-width:155px;">
                      <span class="muted" style="white-space:nowrap;">Progres <b style="color:var(--text);">{{ $projProgress }}%</b></span>
                      <div class="bar" style="height:5px; width:85px; margin-top:0;">
                          <i style="width:{{ $projProgress }}%; background:{{ $projProgress == 100 ? 'var(--success)' : 'var(--primary)' }};"></i>
                      </div>
                  </div>

                  <span class="muted">
                      {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y') }} · {{ $trx->metode_pembayaran ?? '-' }}
                  </span>

                  @if($proj && ($proj->harga ?? 0) > 0)
                  <span class="muted">
                      · Terbayar <b style="color:var(--success);">Rp {{ number_format($proj->totalPaidAmount(), 0, ',', '.') }}</b> / Rp {{ number_format($proj->harga, 0, ',', '.') }}
                  </span>
                  @endif
              </div>

              <div class="trx-actions">
                  <button type="button"
                          class="btn {{ $filterKey === 'verify' ? '' : 'secondary' }}"
                          style="font-size:11px; padding:7px 12px; display:inline-flex; align-items:center; gap:6px;"
                          data-action="{{ route('admin.transactions.update-status', $trx->id_transaction) }}"
                          data-receipt-url="{{ route('admin.transactions.receipt', $trx->id_transaction) }}"
                          data-kode="{{ $trx->kode_transaksi }}"
                          data-project="{{ $proj->nama_project ?? '-' }}"
                          data-client="{{ $trx->client->nama_client ?? '-' }}"
                          data-jumlah="Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}"
                          data-tanggal="{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y') }}"
                          data-metode="{{ $trx->metode_pembayaran ?? '-' }}"
                          data-keterangan="{{ $trx->keterangan ?: 'Tagihan Proyek' }}"
                          data-status="{{ $trx->status_pembayaran }}"
                          data-status-label="{{ $statusLabel }}"
                          data-bukti="{{ $buktiUrl }}"
                          onclick="bukaVerifikasi(this)">
                      <i data-lucide="{{ $buktiUrl ? 'eye' : 'sliders-horizontal' }}" style="width:14px; height:14px;"></i>
                      {{ $buktiUrl ? ($trx->status_pembayaran === 'Pending' ? 'Cek & Verifikasi' : 'Lihat Bukti') : 'Kelola' }}
                  </button>

                  @if($trx->status_pembayaran === 'Lunas')
                      <a href="{{ route('admin.transactions.receipt', $trx->id_transaction) }}"
                         class="btn secondary"
                         style="font-size:11px; padding:7px 12px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                          <i data-lucide="receipt" style="width:14px; height:14px;"></i> Struk
                      </a>
                  @else
                      <a href="{{ route('admin.transactions.invoice', $trx->id_transaction) }}"
                         class="btn secondary"
                         style="font-size:11px; padding:7px 12px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                          <i data-lucide="printer" style="width:14px; height:14px;"></i> Invoice
                      </a>
                  @endif

                  <!-- MENU TITIK TIGA (INVOICE, EDIT, HAPUS) -->
                  <div class="trx-more-wrap">
                      <button type="button" class="btn secondary trx-more-btn" onclick="toggleTrxMenu(this, event)" title="Opsi lainnya">
                          <i data-lucide="more-horizontal" style="width:15px; height:15px;"></i>
                      </button>

                      <div class="trx-more-menu">
                          @if($trx->status_pembayaran === 'Lunas')
                              <a href="{{ route('admin.transactions.invoice', $trx->id_transaction) }}" class="trx-menu-item">
                                  <i data-lucide="printer" style="width:14px; height:14px;"></i> Cetak Invoice
                              </a>
                          @endif

                          <button type="button"
                                  class="trx-menu-item"
                                  data-action="{{ route('admin.transactions.update', $trx->id_transaction) }}"
                                  data-kode="{{ $trx->kode_transaksi }}"
                                  data-project-id="{{ $trx->id_project }}"
                                  data-tanggal="{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('Y-m-d') }}"
                                  data-jumlah="{{ (int) $trx->jumlah_bayar }}"
                                  data-metode="{{ $trx->metode_pembayaran ?? 'Transfer Bank' }}"
                                  data-status="{{ $trx->status_pembayaran }}"
                                  data-keterangan="{{ $trx->keterangan ?? '' }}"
                                  onclick="closeAllTrxMenus(); bukaEditInvoice(this)">
                              <i data-lucide="pencil" style="width:14px; height:14px;"></i> Edit Invoice
                          </button>

                          <form id="formHapusTrx-{{ $trx->id_transaction }}" action="{{ route('admin.transactions.destroy', $trx->id_transaction) }}" method="POST" style="margin:0;">
                              @csrf
                              @method('DELETE')
                              <button type="button"
                                      class="trx-menu-item danger"
                                      data-id="{{ $trx->id_transaction }}"
                                      data-kode="{{ $trx->kode_transaksi }}"
                                      onclick="closeAllTrxMenus(); konfirmasiHapusTrx(this)">
                                  <i data-lucide="trash-2" style="width:14px; height:14px;"></i> Hapus Invoice
                              </button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      @empty
      <div class="card empty" style="padding:45px 20px;">
          <div style="font-size:14px; font-weight:700; color:var(--text); margin-bottom:6px;">Belum ada invoice</div>
          <div class="muted" style="margin-bottom:16px;">Klik tombol "+ Buat Invoice" untuk menerbitkan tagihan termin proyek pertama.</div>
      </div>
      @endforelse

      <div id="trxEmptyFilter" class="card empty" style="display:none; padding:36px 20px;">
          Tidak ada invoice yang cocok dengan filter atau pencarian saat ini.
      </div>
  </div>

  <!-- MODAL CEK BUKTI & VERIFIKASI (1-KLIK KONFIRMASI) -->
  <div id="modalVerifikasi" onclick="if(event.target === this) tutupVerifikasi()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter:blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:560px; margin:36px auto; padding:28px;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:18px;">
              <div>
                  <span id="verifKode" style="font-size:12px; font-weight:800; color:var(--primary);"></span>
                  <h3 id="verifProject" style="margin:4px 0 2px; color:var(--text); font-size:18px;"></h3>
                  <div id="verifClient" class="muted"></div>
              </div>
              <button type="button" onclick="tutupVerifikasi()" class="btn secondary" style="padding:6px 10px; font-size:11px;">Tutup</button>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; padding:16px; border-radius:12px; background:var(--surface); border:1px solid var(--line); margin-bottom:18px; font-size:12px;">
              <div>
                  <div class="muted" style="margin-bottom:4px;">Nominal Tagihan</div>
                  <b id="verifJumlah" style="font-size:16px; color:var(--text);"></b>
              </div>
              <div>
                  <div class="muted" style="margin-bottom:4px;">Status Saat Ini</div>
                  <span id="verifStatusLabel" class="pill" style="display:inline-block; padding:4px 10px;"></span>
              </div>
              <div>
                  <div class="muted" style="margin-bottom:3px;">Tanggal &amp; Metode</div>
                  <span id="verifMeta" style="color:var(--text); font-weight:600;"></span>
              </div>
              <div>
                  <div class="muted" style="margin-bottom:3px;">Keterangan Termin</div>
                  <span id="verifKet" style="color:var(--text); font-weight:600;"></span>
              </div>
          </div>

          <div style="margin-bottom:20px;">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                  <span style="font-size:11px; font-weight:700; color:var(--muted); letter-spacing:0.4px;">BUKTI PEMBAYARAN</span>
                  <a id="verifBuktiLink" href="#" target="_blank" style="display:none; font-size:11px; color:var(--primary); text-decoration:none; font-weight:700;">Buka ukuran penuh &rarr;</a>
              </div>

              <div id="verifBuktiWrap" style="border:1px dashed var(--line); border-radius:12px; padding:14px; text-align:center; background:var(--main);">
                  <img id="verifBuktiImg" src="" alt="Bukti Pembayaran" style="display:none; max-width:100%; max-height:300px; border-radius:8px; margin:0 auto; object-fit:contain;">
                  <div id="verifBuktiEmpty" class="muted" style="padding:28px 10px; line-height:1.6;">
                      Client belum mengunggah foto bukti transfer untuk invoice ini.
                  </div>
              </div>
          </div>

          <form id="formVerifStatus" method="POST" action="#" style="display:flex; gap:10px; flex-wrap:wrap; margin:0;">
              @csrf
              <input type="hidden" name="status_pembayaran" id="verifStatusInput" value="Lunas">

              <button type="button" id="btnSetLunas" onclick="submitVerif('Lunas')" class="btn secondary" style="flex:1; white-space:nowrap; display:inline-flex; align-items:center; justify-content:center; gap:6px; background:rgba(var(--success-rgb),0.14); color:var(--success); border:1px solid rgba(var(--success-rgb),0.38);">
                  <i data-lucide="check-circle-2" style="width:15px; height:15px;"></i> Tandai Lunas
              </button>
              <button type="button" id="btnSetGagal" onclick="submitVerif('Gagal')" class="btn secondary" style="flex:1; white-space:nowrap; display:inline-flex; align-items:center; justify-content:center; gap:6px; background:rgba(var(--danger-rgb),0.12); color:var(--danger); border:1px solid rgba(var(--danger-rgb),0.38);">
                  <i data-lucide="x-circle" style="width:15px; height:15px;"></i> Tolak (Gagal)
              </button>
              <button type="button" id="btnResetPending" onclick="submitVerif('Pending')" class="btn secondary" style="flex:1; white-space:nowrap; display:none; align-items:center; justify-content:center; gap:6px;">
                  <i data-lucide="rotate-ccw" style="width:14px; height:14px;"></i> Reset ke Pending
              </button>
              <a id="btnLihatStruk" href="#" class="btn" style="flex:1; white-space:nowrap; display:none; align-items:center; justify-content:center; gap:6px; text-decoration:none;">
                  <i data-lucide="receipt" style="width:15px; height:15px;"></i> Cetak Struk
              </a>
          </form>
      </div>
  </div>

  <!-- MODAL TAMBAH TRANSAKSI -->
  <div id="formTambahTransaksi" onclick="if(event.target === this) this.style.display='none'" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter: blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:540px; margin:40px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Buat Invoice / Tagihan Termin</h3>

          <form action="{{ route('admin.transactions.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
              @csrf

              <div class="field full">
                  <label>Pilih Proyek</label>
                  <select name="id_project" id="trxProjectSelect" required onchange="updateProjectSummary()">
                      <option value="">-- Pilih Proyek --</option>
                      @foreach($projects as $proj)
                          <option value="{{ $proj->id_project }}"
                                  data-client="{{ $proj->client->nama_client ?? 'Client' }}"
                                  data-progress="{{ $proj->progress }}"
                                  data-harga="{{ (float) ($proj->harga ?? 0) }}"
                                  data-lunas="{{ (float) $proj->total_lunas }}"
                                  data-sisa="{{ (float) $proj->sisa_tagihan }}">
                              {{ $proj->nama_project }} ({{ $proj->client->nama_client ?? 'Client' }} · Progres {{ $proj->progress }}%)
                          </option>
                      @endforeach
                  </select>
              </div>

              <!-- RINGKASAN PROYEK & TOMBOL TERMIN CEPAT -->
              <div id="projectBillingInfo" class="field full" style="display:none; padding:12px; border-radius:10px; background:var(--surface); border:1px solid var(--line);">
                  <div style="display:flex; justify-content:space-between; font-size:11px; margin-bottom:6px;">
                      <span style="color:var(--muted);">Progres Pengerjaan</span>
                      <b id="infoProgress" style="color:var(--primary);">0%</b>
                  </div>
                  <div style="display:flex; justify-content:space-between; font-size:11px; margin-bottom:6px;">
                      <span style="color:var(--muted);">Nilai Kontrak</span>
                      <b id="infoHarga" style="color:var(--text);">Rp 0</b>
                  </div>
                  <div style="display:flex; justify-content:space-between; font-size:11px; margin-bottom:10px;">
                      <span style="color:var(--muted);">Sudah Lunas / Sisa Tagihan</span>
                      <span>
                          <b id="infoLunas" style="color:var(--success);">Rp 0</b> /
                          <b id="infoSisa" style="color:var(--primary);">Rp 0</b>
                      </span>
                  </div>
                  <div id="quickTerminBtns" style="display:flex; gap:8px; flex-wrap:wrap;">
                      <button type="button" class="btn secondary" style="font-size:10px; padding:6px 10px;" onclick="isiTermin('DP 50%', 0.5)">Isi DP 50%</button>
                      <button type="button" class="btn secondary" style="font-size:10px; padding:6px 10px;" onclick="isiTermin('Pelunasan Sisa Tagihan', 1)">Isi Pelunasan Sisa</button>
                  </div>
              </div>

              <div class="field full">
                  <label>Tanggal Invoice</label>
                  <input type="date" name="tanggal_transaksi" required value="{{ date('Y-m-d') }}">
              </div>

              <div class="field full">
                  <label>Keterangan / Nama Termin</label>
                  <input type="text" name="keterangan" id="trxKeterangan" placeholder="Contoh: DP 50% Pembuatan Website / Pelunasan 100%">
              </div>

              <div class="field full">
                  <label>Jumlah Tagihan (Rp) <span id="trxJumlahCustomBadge" style="display:none; margin-left:6px; color:var(--primary); font-weight:700;"></span></label>
                  <input type="hidden" name="jumlah_bayar" id="trxJumlahBayar" required>
                  <div class="trx-choice-grid" id="jumlahChoiceGrid">
                      @php
                          $nominalOptions = [
                              ['val' => '500000', 'title' => 'Rp 500.000', 'sub' => 'Termin Ringan'],
                              ['val' => '750000', 'title' => 'Rp 750.000', 'sub' => 'DP 50% Landing Page'],
                              ['val' => '1500000', 'title' => 'Rp 1.500.000', 'sub' => 'DP 50% Company Profile'],
                              ['val' => '2500000', 'title' => 'Rp 2.500.000', 'sub' => 'DP 50% Toko Online'],
                              ['val' => '3000000', 'title' => 'Rp 3.000.000', 'sub' => 'Lunas Company Profile'],
                              ['val' => '4000000', 'title' => 'Rp 4.000.000', 'sub' => 'DP 50% Web App'],
                              ['val' => '5000000', 'title' => 'Rp 5.000.000', 'sub' => 'Lunas Toko Online'],
                              ['val' => '8000000', 'title' => 'Rp 8.000.000', 'sub' => 'Lunas Web App'],
                              ['val' => '12000000', 'title' => 'Rp 12.000.000', 'sub' => 'Lunas Multi-Role'],
                              ['val' => '15000000', 'title' => 'Rp 15.000.000', 'sub' => 'Lunas Enterprise'],
                          ];
                      @endphp
                      @foreach($nominalOptions as $opt)
                          <button type="button" class="trx-choice-card" data-value="{{ $opt['val'] }}" onclick="selectTrxChoice('trxJumlahBayar', 'jumlahChoiceGrid', this)">
                              <b>{{ $opt['title'] }}</b>
                              <span>{{ $opt['sub'] }}</span>
                          </button>
                      @endforeach
                  </div>
              </div>

              <div class="field full">
                  <label>Metode Pembayaran</label>
                  <input type="hidden" name="metode_pembayaran" id="trxMetodeInput" value="Transfer Bank" required>
                  <div class="trx-choice-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));" id="metodeChoiceGrid">
                      <button type="button" class="trx-choice-card active" data-value="Transfer Bank" onclick="selectTrxChoice('trxMetodeInput', 'metodeChoiceGrid', this)">
                          <i data-lucide="landmark" style="width:15px; height:15px; color:var(--primary);"></i>
                          <b>Transfer Bank</b>
                      </button>
                      <button type="button" class="trx-choice-card" data-value="QRIS" onclick="selectTrxChoice('trxMetodeInput', 'metodeChoiceGrid', this)">
                          <i data-lucide="qr-code" style="width:15px; height:15px; color:var(--primary);"></i>
                          <b>QRIS</b>
                      </button>
                      <button type="button" class="trx-choice-card" data-value="E-Wallet" onclick="selectTrxChoice('trxMetodeInput', 'metodeChoiceGrid', this)">
                          <i data-lucide="smartphone" style="width:15px; height:15px; color:var(--primary);"></i>
                          <b>E-Wallet</b>
                      </button>
                      <button type="button" class="trx-choice-card" data-value="Cash" onclick="selectTrxChoice('trxMetodeInput', 'metodeChoiceGrid', this)">
                          <i data-lucide="banknote" style="width:15px; height:15px; color:var(--primary);"></i>
                          <b>Cash</b>
                      </button>
                  </div>
              </div>

              <div class="field full">
                  <label>Status Awal</label>
                  <input type="hidden" name="status_pembayaran" id="trxStatusInput" value="Pending" required>
                  <div class="trx-choice-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));" id="statusChoiceGrid">
                      <button type="button" class="trx-choice-card active" data-value="Pending" onclick="selectTrxChoice('trxStatusInput', 'statusChoiceGrid', this)">
                          <b>Pending</b>
                          <span>Menunggu bayar</span>
                      </button>
                      <button type="button" class="trx-choice-card" data-value="Lunas" onclick="selectTrxChoice('trxStatusInput', 'statusChoiceGrid', this)">
                          <b style="color:var(--success);">Lunas</b>
                          <span>Sudah dibayar</span>
                      </button>
                      <button type="button" class="trx-choice-card" data-value="Gagal" onclick="selectTrxChoice('trxStatusInput', 'statusChoiceGrid', this)">
                          <b style="color:var(--danger);">Gagal</b>
                          <span>Dibatalkan</span>
                      </button>
                  </div>
              </div>

              <div class="field full">
                  <label>Bukti Pembayaran (Opsional)</label>
                  <input type="file" name="bukti_pembayaran" accept="image/*">
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Terbitkan Invoice</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="document.getElementById('formTambahTransaksi').style.display='none'">Batal</button>
              </div>
          </form>
      </div>
  </div>

  <!-- MODAL EDIT INVOICE -->
  <div id="modalEditTransaksi" onclick="if(event.target === this) tutupEditInvoice()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter: blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:520px; margin:40px auto; padding:30px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
              <div>
                  <span id="editTrxKode" style="font-size:11px; font-weight:800; color:var(--primary);"></span>
                  <h3 style="margin:2px 0 0; color:var(--text);">Edit Invoice</h3>
              </div>
              <button type="button" class="btn secondary" style="padding:6px 10px; font-size:11px;" onclick="tutupEditInvoice()">Tutup</button>
          </div>

          <form id="formEditTransaksi" method="POST" action="#" class="form-grid">
              @csrf
              @method('PUT')

              <div class="field full">
                  <label>Proyek</label>
                  <select name="id_project" id="editTrxProject" required>
                      @foreach($projects as $proj)
                          <option value="{{ $proj->id_project }}">
                              {{ $proj->nama_project }} ({{ $proj->client->nama_client ?? 'Client' }})
                          </option>
                      @endforeach
                  </select>
              </div>

              <div class="field">
                  <label>Tanggal Invoice</label>
                  <input type="date" name="tanggal_transaksi" id="editTrxTanggal" required>
              </div>

              <div class="field">
                  <label>Jumlah Tagihan (Rp)</label>
                  <select name="jumlah_bayar" id="editTrxJumlah" required>
                      <option value="">-- Pilih Nominal Tagihan --</option>
                      <option value="500000">Rp 500.000</option>
                      <option value="750000">Rp 750.000 (DP 50% Landing Page)</option>
                      <option value="1500000">Rp 1.500.000 (DP 50% Company Profile)</option>
                      <option value="2500000">Rp 2.500.000 (DP 50% Toko Online)</option>
                      <option value="3000000">Rp 3.000.000 (Lunas Company Profile)</option>
                      <option value="4000000">Rp 4.000.000 (DP 50% Web App)</option>
                      <option value="5000000">Rp 5.000.000 (Lunas Toko Online)</option>
                      <option value="6000000">Rp 6.000.000 (DP 50% Multi-Role)</option>
                      <option value="7500000">Rp 7.500.000 (DP 50% Enterprise)</option>
                      <option value="8000000">Rp 8.000.000 (Lunas Web App)</option>
                      <option value="12000000">Rp 12.000.000 (Lunas Multi-Role)</option>
                      <option value="15000000">Rp 15.000.000 (Lunas Enterprise)</option>
                  </select>
              </div>

              <div class="field">
                  <label>Metode Pembayaran</label>
                  <select name="metode_pembayaran" id="editTrxMetode" required>
                      <option value="Transfer Bank">Transfer Bank</option>
                      <option value="Cash">Cash</option>
                      <option value="QRIS">QRIS</option>
                      <option value="E-Wallet">E-Wallet</option>
                  </select>
              </div>

              <div class="field">
                  <label>Status Pembayaran</label>
                  <select name="status_pembayaran" id="editTrxStatus" required>
                      <option value="Pending">Pending</option>
                      <option value="Lunas">Lunas</option>
                      <option value="Gagal">Gagal</option>
                  </select>
              </div>

              <div class="field full">
                  <label>Keterangan / Nama Termin</label>
                  <input type="text" name="keterangan" id="editTrxKeterangan" placeholder="Contoh: DP 50% Pembuatan Website / Pelunasan 100%">
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Perubahan</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="tutupEditInvoice()">Batal</button>
              </div>
          </form>
      </div>
  </div>
</section>

<style>
    .trx-tabs {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .trx-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 9px;
        border: 1px solid var(--line);
        background: transparent;
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }
    .trx-tab:hover {
        color: var(--text);
        background: var(--surface);
    }
    .trx-tab.active {
        color: var(--primary);
        background: rgba(var(--primary-rgb), 0.12);
        border-color: rgba(var(--primary-rgb), 0.3);
    }
    .trx-tab-count {
        padding: 1px 6px;
        border-radius: 20px;
        font-size: 10px;
        background: var(--surface);
        color: var(--text);
    }
    .trx-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .trx-card {
        padding: 18px 22px;
        position: relative;
    }
    .trx-card.menu-open {
        z-index: 30;
    }
    .trx-card:hover {
        border-color: var(--surface-border-hover);
    }
    .trx-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }
    .trx-amount-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .trx-bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid var(--line);
    }
    .trx-meta-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .trx-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .trx-more-wrap {
        position: relative;
    }
    .trx-more-btn {
        padding: 7px 9px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .trx-more-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        min-width: 165px;
        background: var(--dropdown-bg);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 6px;
        box-shadow: var(--shadow-dropdown);
        z-index: 40;
    }
    .trx-more-menu.show {
        display: block;
    }
    .trx-menu-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border: none;
        background: transparent;
        color: var(--text);
        font-size: 12px;
        font-weight: 500;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        text-align: left;
    }
    .trx-menu-item:hover {
        background: var(--surface);
    }
    .trx-menu-item.danger {
        color: var(--danger);
    }
    .trx-menu-item.danger:hover {
        background: rgba(var(--danger-rgb), 0.1);
    }
    .trx-code {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: 0.2px;
    }
    .trx-meta-chip {
        font-size: 10px;
        font-weight: 700;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--line);
        padding: 2px 8px;
        border-radius: 6px;
    }
    .trx-choice-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    .trx-choice-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--input-bg);
        color: var(--text);
        cursor: pointer;
        text-align: left;
        transition: 0.2s;
    }
    .trx-choice-card:hover {
        border-color: var(--surface-border-hover);
        background: var(--surface);
    }
    .trx-choice-card.active {
        border-color: var(--primary);
        background: rgba(var(--primary-rgb), 0.12);
        box-shadow: 0 0 0 1px rgba(var(--primary-rgb), 0.25);
    }
    .trx-choice-card b {
        font-size: 12px;
        color: var(--text);
    }
    .trx-choice-card span {
        font-size: 10px;
        color: var(--muted);
    }
</style>

<script>
    let activeTrxFilter = 'all';

    function setTrxFilter(filter, btn) {
        activeTrxFilter = filter;
        document.querySelectorAll('#trxTabs .trx-tab').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
        applyTransactionFilters();
    }

    function applyTransactionFilters() {
        const query = (document.getElementById('searchTransaction').value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('#transactionList .trx-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const statusMatch = activeTrxFilter === 'all' || card.dataset.status === activeTrxFilter;
            const searchMatch = !query || (card.dataset.search || '').includes(query);
            const show = statusMatch && searchMatch;
            card.style.display = show ? 'block' : 'none';
            if (show) visibleCount++;
        });

        const emptyMsg = document.getElementById('trxEmptyFilter');
        if (emptyMsg && cards.length > 0) {
            emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    function bukaVerifikasi(btn) {
        const d = btn.dataset;
        document.getElementById('formVerifStatus').action = d.action;
        document.getElementById('verifKode').textContent = d.kode;
        document.getElementById('verifProject').textContent = d.project;
        document.getElementById('verifClient').textContent = 'Client: ' + d.client;
        document.getElementById('verifJumlah').textContent = d.jumlah;
        document.getElementById('verifMeta').textContent = d.tanggal + ' · ' + d.metode;
        document.getElementById('verifKet').textContent = d.keterangan;

        const statusBadge = document.getElementById('verifStatusLabel');
        statusBadge.textContent = d.statusLabel;
        if (d.status === 'Lunas') {
            statusBadge.style.cssText = 'display:inline-block; padding:4px 10px; color:var(--success); background:rgba(var(--success-rgb),0.14); border:1px solid rgba(var(--success-rgb),0.3);';
        } else if (d.status === 'Gagal') {
            statusBadge.style.cssText = 'display:inline-block; padding:4px 10px; color:var(--danger); background:rgba(var(--danger-rgb),0.14); border:1px solid rgba(var(--danger-rgb),0.3);';
        } else if (d.bukti) {
            statusBadge.style.cssText = 'display:inline-block; padding:4px 10px; color:#60a5fa; background:rgba(96,165,250,0.14); border:1px solid rgba(96,165,250,0.35);';
        } else {
            statusBadge.style.cssText = 'display:inline-block; padding:4px 10px; color:var(--primary); background:rgba(var(--primary-rgb),0.12); border:1px solid rgba(var(--primary-rgb),0.28);';
        }

        const img = document.getElementById('verifBuktiImg');
        const empty = document.getElementById('verifBuktiEmpty');
        const link = document.getElementById('verifBuktiLink');

        if (d.bukti) {
            img.src = d.bukti;
            img.style.display = 'block';
            empty.style.display = 'none';
            link.href = d.bukti;
            link.style.display = 'inline-block';
        } else {
            img.src = '';
            img.style.display = 'none';
            empty.style.display = 'block';
            link.style.display = 'none';
        }

        document.getElementById('btnSetLunas').style.display = d.status !== 'Lunas' ? 'inline-flex' : 'none';
        document.getElementById('btnSetGagal').style.display = d.status !== 'Gagal' ? 'inline-flex' : 'none';
        document.getElementById('btnResetPending').style.display = d.status !== 'Pending' ? 'inline-flex' : 'none';
        const btnStruk = document.getElementById('btnLihatStruk');
        if (d.status === 'Lunas' && d.receiptUrl) {
            btnStruk.href = d.receiptUrl;
            btnStruk.style.display = 'inline-flex';
        } else {
            btnStruk.style.display = 'none';
        }
        document.getElementById('modalVerifikasi').style.display = 'block';
    }

    function tutupVerifikasi() {
        document.getElementById('modalVerifikasi').style.display = 'none';
    }

    function submitVerif(status) {
        document.getElementById('verifStatusInput').value = status;
        document.getElementById('formVerifStatus').submit();
    }

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
    }

    function updateProjectSummary() {
        const select = document.getElementById('trxProjectSelect');
        const box = document.getElementById('projectBillingInfo');
        const opt = select.options[select.selectedIndex];

        if (!opt || !opt.value) {
            box.style.display = 'none';
            return;
        }

        const progress = Number(opt.dataset.progress || 0);
        const harga = Number(opt.dataset.harga || 0);
        const lunas = Number(opt.dataset.lunas || 0);
        const sisa = Number(opt.dataset.sisa || 0);

        document.getElementById('infoProgress').textContent = progress + '%';
        document.getElementById('infoHarga').textContent = harga > 0 ? formatRupiah(harga) : 'Belum diatur';
        document.getElementById('infoLunas').textContent = formatRupiah(lunas);
        document.getElementById('infoSisa').textContent = harga > 0 ? formatRupiah(sisa) : '-';
        document.getElementById('quickTerminBtns').style.display = harga > 0 ? 'flex' : 'none';

        box.style.display = 'flex';
    }

    function selectTrxChoice(inputId, gridId, btn) {
        document.getElementById(inputId).value = btn.dataset.value;
        document.querySelectorAll('#' + gridId + ' .trx-choice-card').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
        if (inputId === 'trxJumlahBayar') {
            document.getElementById('trxJumlahCustomBadge').style.display = 'none';
        }
    }

    function isiTermin(label, ratio) {
        const select = document.getElementById('trxProjectSelect');
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;

        const harga = Number(opt.dataset.harga || 0);
        const sisa = Number(opt.dataset.sisa || 0);
        const nominal = String(ratio < 1 ? Math.round(harga * ratio) : Math.round(sisa));
        document.getElementById('trxJumlahBayar').value = nominal;

        const gridCards = document.querySelectorAll('#jumlahChoiceGrid .trx-choice-card');
        let matched = false;
        gridCards.forEach(card => {
            if (card.dataset.value === nominal) {
                card.classList.add('active');
                matched = true;
            } else {
                card.classList.remove('active');
            }
        });

        const badge = document.getElementById('trxJumlahCustomBadge');
        if (!matched) {
            badge.textContent = '(Terpilih: ' + formatRupiah(nominal) + ')';
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }

        document.getElementById('trxKeterangan').value = label + ' (' + opt.text.split('(')[0].trim() + ')';
    }

    function bukaEditInvoice(btn) {
        const d = btn.dataset;
        const selectJumlah = document.getElementById('editTrxJumlah');
        const nominal = String(d.jumlah || '0');

        if (![...selectJumlah.options].some(o => o.value === nominal)) {
            const customOpt = document.createElement('option');
            customOpt.value = nominal;
            customOpt.textContent = formatRupiah(nominal);
            selectJumlah.appendChild(customOpt);
        }

        document.getElementById('formEditTransaksi').action = d.action;
        document.getElementById('editTrxKode').textContent = d.kode;
        document.getElementById('editTrxProject').value = d.projectId;
        document.getElementById('editTrxTanggal').value = d.tanggal;
        selectJumlah.value = nominal;
        document.getElementById('editTrxMetode').value = d.metode;
        document.getElementById('editTrxStatus').value = d.status;
        document.getElementById('editTrxKeterangan').value = d.keterangan || '';

        document.getElementById('modalEditTransaksi').style.display = 'block';
    }

    function tutupEditInvoice() {
        document.getElementById('modalEditTransaksi').style.display = 'none';
    }

    function konfirmasiHapusTrx(btn) {
        const id = btn.dataset.id;
        const kode = btn.dataset.kode;
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';

        Swal.fire({
            title: 'Hapus Invoice ' + kode + '?',
            text: 'Data invoice beserta bukti pembayarannya akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: isDark ? '#ff6b00' : '#ea580c',
            cancelButtonColor: isDark ? '#333333' : '#78716c',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: isDark ? '#1a1a1a' : '#ffffff',
            color: isDark ? '#f8fafc' : '#1c1917',
            borderRadius: '15px'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formHapusTrx-' + id).submit();
            }
        });
    }

    function toggleTrxMenu(btn, event) {
        event.stopPropagation();
        const card = btn.closest('.trx-card');
        const menu = btn.nextElementSibling;
        const isOpen = menu.classList.contains('show');

        closeAllTrxMenus();
        if (!isOpen) {
            menu.classList.add('show');
            if (card) card.classList.add('menu-open');
        }
    }

    function closeAllTrxMenus() {
        document.querySelectorAll('.trx-more-menu.show').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.trx-card.menu-open').forEach(c => c.classList.remove('menu-open'));
    }

    document.addEventListener('click', closeAllTrxMenus);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllTrxMenus();
            document.getElementById('formTambahTransaksi').style.display = 'none';
            tutupVerifikasi();
            tutupEditInvoice();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        ['formTambahTransaksi', 'modalVerifikasi', 'modalEditTransaksi'].forEach(function (id) {
            const modal = document.getElementById(id);
            if (modal) {
                document.body.appendChild(modal);
            }
        });
    });
</script>
@endsection
