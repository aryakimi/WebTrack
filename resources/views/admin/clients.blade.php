@extends('layouts.app')
@section('title', 'Daftar Client')
@section('custom_error_alert', true)

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="page active">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
      <div>
          <h1>Daftar Client</h1>
          <p class="subtitle" style="margin:0;">Lihat informasi kontak dan perusahaan yang bekerja sama.</p>
      </div>
  </div>
  
  <!-- KOTAK STATISTIK -->
  <div class="grid stats" style="grid-template-columns: repeat(2, 1fr); margin-top:0; margin-bottom: 24px; max-width: 600px;">
      <div class="card">
          <div class="stat-top">Total Client <span class="stat-icon"><i data-lucide="briefcase" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px;">{{ $totalClients }}</div>
          <div class="stat-note">Perusahaan / klien terdaftar</div>
      </div>
      <div class="card">
          <div class="stat-top">Client Aktif <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);"><i data-lucide="check-circle-2" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--success);">
              {{ $clients->filter(fn($c) => $c->total_projects > 0)->count() }}
          </div>
          <div class="stat-note">Memiliki proyek aktif</div>
      </div>
  </div>

  <!-- TABEL DAFTAR CLIENT -->
  <div class="table-wrap">
      <div style="padding: 16px 16px 0 16px;">
          <h3 style="margin:0; font-size:15px;">Semua Client</h3>
      </div>
      
      <table style="margin-top:10px;">
          <thead>
              <tr>
                  <th style="padding: 10px 16px; font-size: 12px;">Nama Client</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Kontak</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Alamat</th>
                  <th style="padding: 10px 16px; font-size: 12px; text-align:center;">Tanggal Mesen</th>
                  <th style="padding: 10px 16px; font-size: 12px; text-align:center;">Proyek</th>
                  <th style="padding: 10px 16px; font-size: 12px; text-align:right;">Aksi</th>
              </tr>
          </thead>
          <tbody>
              @forelse($clients as $c)
              <tr style="transition:0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                  <td style="padding: 10px 16px;">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div style="width:30px; height:30px; background:rgba(255,107,0,0.1); color:var(--primary); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:bold;">
                              {{ strtoupper(substr($c->nama_client, 0, 2)) }}
                          </div>
                          <div>
                              <b style="font-size:12px; color:var(--text); display:block;">{{ $c->nama_client }}</b>
                              <span style="color:var(--muted); font-size:10px;">ID: #{{ $c->id_client }}</span>
                          </div>
                      </div>
                  </td>
                  <td style="padding: 10px 16px;">
                      <div style="font-size:11px; color:var(--text); display:flex; align-items:center; gap:5px;">
                          <i data-lucide="mail" style="width:12px; height:12px; color:var(--muted);"></i> {{ $c->email ?? '-' }}
                      </div>
                      <div style="font-size:10px; color:var(--muted); margin-top:3px; display:flex; align-items:center; gap:5px;">
                          <i data-lucide="phone" style="width:11px; height:11px;"></i> {{ $c->no_telepon ?? '-' }}
                      </div>
                  </td>
                  <td style="padding: 10px 16px;">
                      <span style="color:var(--muted); font-size:11px; display:block; max-width:200px; line-height:1.3;">
                          {{ $c->alamat ?? '-' }}
                      </span>
                  </td>
                  <td style="padding: 10px 16px; text-align:center;">
                      <span style="color:var(--text); font-size:11px;">
                          @if($c->tanggal_mesen)
                              <span style="display:inline-flex; align-items:center; gap:5px;">
                                  <i data-lucide="calendar" style="width:12px; height:12px; color:var(--muted);"></i>
                                  {{ \Carbon\Carbon::parse($c->tanggal_mesen)->format('d M Y') }}
                              </span>
                          @else
                              -
                          @endif
                      </span>
                  </td>
                  <td style="padding: 10px 16px; text-align:center;">
                      <span class="pill" style="background:rgba(255,255,255,0.05); color:var(--text); padding:4px 10px; font-size:11px; border-radius:20px; font-weight:bold; border:1px solid var(--line);">
                          {{ $c->total_projects }} Proyek
                      </span>
                  </td>
                  <td style="padding: 10px 16px; text-align:right;">
                      <div style="display:inline-flex; gap:6px; align-items:center;">
                          <button type="button"
                                  class="btn secondary"
                                  style="padding:4px 9px; font-size:10px;"
                                  data-action="{{ route('admin.clients.update', $c->id_client) }}"
                                  data-nama="{{ $c->nama_client }}"
                                  data-email="{{ $c->email ?? '' }}"
                                  data-telepon="{{ $c->no_telepon ?? '' }}"
                                  data-alamat="{{ $c->alamat ?? '' }}"
                                  onclick="bukaEditClient(this)">
                              Edit
                          </button>
                          <form id="formHapusClient-{{ $c->id_client }}" action="{{ route('admin.clients.destroy', $c->id_client) }}" method="POST" style="display:inline-block; margin:0;">
                              @csrf
                              @method('DELETE')
                              <button type="button" data-id="{{ $c->id_client }}" data-nama="{{ $c->nama_client }}" onclick="konfirmasiHapusClient(this)" style="background:transparent; color:var(--danger); padding:4px 8px; font-size:10px; font-weight:bold; border:1px solid var(--danger); cursor:pointer; border-radius:4px; transition:0.3s;" onmouseover="this.style.background='var(--danger)'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='var(--danger)';">
                                  Hapus
                              </button>
                          </form>
                      </div>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="6" style="text-align:center; padding: 40px; color:var(--muted);">
                      Belum ada data client. Silakan buat proyek baru untuk menambahkan client.
                  </td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>

  <!-- MODAL EDIT CLIENT -->
  <div id="modalEditClient" onclick="if(event.target === this) tutupEditClient()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter:blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:480px; margin:50px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Edit Data Client</h3>

          <form id="formEditClient" method="POST" action="#" autocomplete="off" class="form-grid">
              @csrf
              @method('PUT')

              <div class="field full">
                  <label>Nama Client / Perusahaan</label>
                  <input type="text" name="nama_client" id="editClientNama" required>
              </div>

              <div class="field">
                  <label>Email Login</label>
                  <input type="email" name="email" id="editClientEmail" placeholder="client@perusahaan.com">
              </div>

              <div class="field">
                  <label>No Telepon</label>
                  <input type="text" name="no_telepon" id="editClientTelepon" placeholder="08123456789">
              </div>

              <div class="field full">
                  <label>Alamat</label>
                  <textarea name="alamat" id="editClientAlamat" placeholder="Alamat lengkap..."></textarea>
              </div>

              <div class="field full">
                  <label>Reset Password Login Client (Opsional)</label>
                  <input type="password" name="password" autocomplete="new-password" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah password">
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Perubahan</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="tutupEditClient()">Batal</button>
              </div>
          </form>
      </div>
  </div>
</section>

<script>
    function bukaEditClient(btn) {
        const d = btn.dataset;
        document.getElementById('formEditClient').action = d.action;
        document.getElementById('editClientNama').value = d.nama;
        document.getElementById('editClientEmail').value = d.email || '';
        document.getElementById('editClientTelepon').value = d.telepon || '';
        document.getElementById('editClientAlamat').value = d.alamat || '';
        document.getElementById('modalEditClient').style.display = 'block';
    }

    function tutupEditClient() {
        document.getElementById('modalEditClient').style.display = 'none';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupEditClient();
    });

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modalEditClient');
        if (modal) document.body.appendChild(modal);
    });
    function konfirmasiHapusClient(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';

        Swal.fire({
            title: 'Hapus Client ' + nama + '?',
            text: "Data client akan dihapus permanen. Pastikan client ini tidak memiliki proyek aktif!",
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
                document.getElementById('formHapusClient-' + id).submit();
            }
        })
    }

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Tidak Dapat Menghapus',
            text: @json(session('error')),
            showCancelButton: true,
            confirmButtonText: 'Cek Daftar Proyek',
            cancelButtonText: 'Tutup',
            background: document.documentElement.getAttribute('data-theme') !== 'light' ? '#1a1a1a' : '#ffffff',
            color: document.documentElement.getAttribute('data-theme') !== 'light' ? '#f8fafc' : '#1c1917',
            confirmButtonColor: '#ff6b00',
            cancelButtonColor: document.documentElement.getAttribute('data-theme') !== 'light' ? '#333333' : '#78716c',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('admin.projects') }}";
            }
        });
    @endif
</script>
@endsection