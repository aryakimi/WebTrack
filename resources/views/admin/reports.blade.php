@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<style>
    @media print {
        .sidebar, .topbar, .no-print { display: none !important; }
        body { background: white !important; color: black !important; background-image: none !important; }
        .main { margin: 0 !important; padding: 0 !important; }
        .content { padding: 0 !important; }
        .card { border: 1px solid #ccc !important; background: white !important; box-shadow: none !important; color: black !important; }
        .stat-num, h1, h3, b, span, td, th { color: black !important; }
        .pill { border: 1px solid #000 !important; color: black !important; background: transparent !important; }
        th { background: #eee !important; }
    }
</style>

<section class="page active">
  <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
      <div>
          <h1>Laporan Kinerja &amp; Proyek</h1>
          <p class="subtitle" style="margin:0;">Rekapitulasi terpadu proyek, keuangan tagihan, status tugas, dan performa tim.</p>
      </div>
      <button class="btn" onclick="window.print()" style="display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="printer" style="width:16px; height:16px;"></i> Cetak Laporan
      </button>
  </div>

  <!-- REKAP PROYEK -->
  <div class="section-head">
      <h3>Rekap Proyek</h3>
  </div>
  <div class="grid stats" style="grid-template-columns: repeat(3, 1fr); margin-top:0; margin-bottom:24px;">
      <div class="card">
          <div class="stat-top">
              Total Proyek
              <span class="stat-icon">
                  <i data-lucide="folder" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:22px;">{{ $totalProjects }}</div>
          <div class="stat-note">Seluruh proyek terdaftar</div>
      </div>
      <div class="card">
          <div class="stat-top">
              Proyek Selesai (Done)
              <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);">
                  <i data-lucide="check-circle-2" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:22px; color:var(--success);">{{ $doneProjects }}</div>
          <div class="stat-note"><span class="green">●</span> Progres mencapai 100%</div>
      </div>
      <div class="card">
          <div class="stat-top">
              Berjalan / Pending
              <span class="stat-icon">
                  <i data-lucide="clock" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:22px; color:var(--primary);">{{ $onProgressProjects }}</div>
          <div class="stat-note"><span class="orange">●</span> Masih dalam pengerjaan</div>
      </div>
  </div>

  <!-- REKAP KEUANGAN & BILLING -->
  <div class="section-head">
      <h3>Rekap Keuangan &amp; Tagihan</h3>
  </div>
  <div class="grid stats" style="grid-template-columns: repeat(3, 1fr); margin-top:0; margin-bottom:24px;">
      <div class="card">
          <div class="stat-top">
              Total Pendapatan (Lunas)
              <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);">
                  <i data-lucide="wallet" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:var(--success);">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
          <div class="stat-note">Pembayaran terverifikasi lunas</div>
      </div>
      <div class="card">
          <div class="stat-top">
              Tagihan Pending
              <span class="stat-icon">
                  <i data-lucide="hourglass" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:var(--primary);">Rp {{ number_format($totalPendingBilling, 0, ',', '.') }}</div>
          <div class="stat-note">Menunggu pembayaran / verifikasi</div>
      </div>
      <div class="card">
          <div class="stat-top">
              Invoice Lunas
              <span class="stat-icon" style="color:#60a5fa; background:rgba(96,165,250,0.12); border-color:rgba(96,165,250,0.28);">
                  <i data-lucide="receipt" style="width:16px; height:16px;"></i>
              </span>
          </div>
          <div class="stat-num" style="font-size:21px; color:#60a5fa;">{{ $paidInvoices }} / {{ $totalInvoices }}</div>
          <div class="stat-note">Rasio invoice terselesaikan</div>
      </div>
  </div>

  <!-- REKAP TUGAS -->
  <div class="section-head">
      <h3>Rekap Status Tugas</h3>
  </div>
  <div class="grid stats" style="grid-template-columns: repeat(4, 1fr); margin-top:0; margin-bottom:26px;">
      <div class="card" style="padding:16px; text-align:center;">
          <div class="stat-top" style="justify-content:center;">Total Tugas</div>
          <div class="stat-num" style="font-size:22px;">{{ $totalTasks }}</div>
      </div>
      <div class="card" style="padding:16px; text-align:center;">
          <div class="stat-top" style="justify-content:center; color:var(--success);">Done</div>
          <div class="stat-num" style="font-size:22px; color:var(--success);">{{ $doneTasks }}</div>
      </div>
      <div class="card" style="padding:16px; text-align:center;">
          <div class="stat-top" style="justify-content:center; color:var(--primary);">Review</div>
          <div class="stat-num" style="font-size:22px; color:var(--primary);">{{ $reviewTasks }}</div>
      </div>
      <div class="card" style="padding:16px; text-align:center;">
          <div class="stat-top" style="justify-content:center; color:var(--danger);">To Do / Progress</div>
          <div class="stat-num" style="font-size:22px; color:var(--danger);">{{ $todoTasks + $inProgressTasks }}</div>
      </div>
  </div>

  <!-- TABEL REKAP PROYEK & PEMBAYARAN -->
  <div class="section-head">
      <h3>Rekap Proyek &amp; Pembayaran</h3>
  </div>
  <div class="table-wrap" style="margin-bottom:26px;">
      <table>
          <thead>
              <tr>
                  <th style="padding: 12px 16px;">Nama Proyek</th>
                  <th style="padding: 12px 16px;">Client</th>
                  <th style="padding: 12px 16px; text-align:center;">Progres</th>
                  <th style="padding: 12px 16px;">Nilai Kontrak</th>
                  <th style="padding: 12px 16px;">Sudah Lunas</th>
                  <th style="padding: 12px 16px; text-align:center;">Status</th>
              </tr>
          </thead>
          <tbody>
              @forelse($projectSummaries as $ps)
              <tr style="transition:0.3s;" onmouseover="this.style.background='var(--surface-faint)'" onmouseout="this.style.background='transparent'">
                  <td style="padding: 12px 16px;">
                      <b style="font-size:12px; color:var(--text);">{{ $ps->nama_project }}</b>
                  </td>
                  <td style="padding: 12px 16px;">
                      <span style="color:var(--muted); font-size:12px;">{{ $ps->client->nama_client ?? '-' }}</span>
                  </td>
                  <td style="padding: 12px 16px; text-align:center;">
                      <div style="display:flex; align-items:center; gap:8px; justify-content:center;">
                          <div style="width:60px; height:6px; background:var(--line); border-radius:10px; overflow:hidden;">
                              <div style="width:{{ $ps->progress }}%; height:100%; background:{{ $ps->progress == 100 ? 'var(--success)' : 'var(--primary)' }};"></div>
                          </div>
                          <span style="font-size:11px; font-weight:bold; color:var(--text);">{{ $ps->progress }}%</span>
                      </div>
                  </td>
                  <td style="padding: 12px 16px;">
                      <span style="font-size:12px; color:var(--text);">
                          {{ ($ps->harga ?? 0) > 0 ? 'Rp ' . number_format($ps->harga, 0, ',', '.') : '-' }}
                      </span>
                  </td>
                  <td style="padding: 12px 16px;">
                      <b style="font-size:12px; color:var(--success);">Rp {{ number_format($ps->total_lunas, 0, ',', '.') }}</b>
                  </td>
                  <td style="padding: 12px 16px; text-align:center;">
                      <span class="pill" style="background:{{ $ps->status == 'Done' ? 'rgba(var(--success-rgb),0.15)' : 'rgba(var(--primary-rgb),0.1)' }}; color:{{ $ps->status == 'Done' ? 'var(--success)' : 'var(--primary)' }}; border-color:{{ $ps->status == 'Done' ? 'rgba(var(--success-rgb),0.3)' : 'rgba(var(--primary-rgb),0.2)' }};">
                          {{ $ps->status }}
                      </span>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="6" style="text-align:center; padding: 30px; color:var(--muted);">Belum ada data proyek.</td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>

  <!-- TABEL KINERJA ANGGOTA -->
  <div class="section-head">
      <h3>Rekap Kinerja Anggota Tim</h3>
  </div>
  
  <div class="table-wrap">
      <table>
          <thead>
              <tr>
                  <th style="padding: 12px 16px;">Nama Anggota</th>
                  <th style="padding: 12px 16px;">Posisi</th>
                  <th style="padding: 12px 16px; text-align:center;">Total Tugas</th>
                  <th style="padding: 12px 16px; text-align:center;">Selesai (Done)</th>
                  <th style="padding: 12px 16px; text-align:center;">Tersisa</th>
                  <th style="padding: 12px 16px; text-align:center;">Tingkat Penyelesaian</th>
              </tr>
          </thead>
          <tbody>
              @forelse($teamPerformance as $t)
              <tr style="transition:0.3s;" onmouseover="this.style.background='var(--surface-faint)'" onmouseout="this.style.background='transparent'">
                  <td style="padding: 12px 16px;">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div style="width:30px; height:30px; background:rgba(var(--primary-rgb),0.1); color:var(--primary); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:bold; overflow:hidden;">
                              @if($t->foto)
                                  <img src="{{ asset('storage/' . $t->foto) }}" alt="{{ $t->nama_member }}" style="width:100%; height:100%; object-fit:cover;">
                              @else
                                  {{ strtoupper(substr($t->nama_member, 0, 2)) }}
                              @endif
                          </div>
                          <b style="font-size:12px; color:var(--text);">{{ $t->nama_member }}</b>
                      </div>
                  </td>
                  <td style="padding: 12px 16px;">
                      <span style="color:var(--muted); font-size:12px;">{{ $t->posisi }}</span>
                  </td>
                  <td style="padding: 12px 16px; text-align:center; font-size:13px; font-weight:bold;">
                      {{ $t->total_tasks }}
                  </td>
                  <td style="padding: 12px 16px; text-align:center;">
                      <span class="pill" style="background:rgba(var(--success-rgb),0.14); color:var(--success); border:1px solid rgba(var(--success-rgb),0.3);">{{ $t->done_tasks }}</span>
                  </td>
                  <td style="padding: 12px 16px; text-align:center;">
                      @if($t->pending_tasks > 0)
                          <span class="pill" style="background:rgba(var(--primary-rgb),0.12); color:var(--primary); border:1px solid rgba(var(--primary-rgb),0.3);">{{ $t->pending_tasks }}</span>
                      @else
                          <span style="color:var(--muted);">-</span>
                      @endif
                  </td>
                  <td style="padding: 12px 16px; text-align:center;">
                      <div style="display:flex; align-items:center; gap:8px; justify-content:center;">
                          <div style="width:60px; height:6px; background:var(--line); border-radius:10px; overflow:hidden;">
                              <div style="width:{{ $t->completion_rate }}%; height:100%; background:var(--success);"></div>
                          </div>
                          <span style="font-size:11px; font-weight:bold; color:var(--text);">{{ $t->completion_rate }}%</span>
                      </div>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="6" style="text-align:center; padding: 30px; color:var(--muted);">
                      Belum ada data anggota tim.
                  </td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>
</section>
@endsection
