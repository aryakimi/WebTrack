@extends('layouts.app')
@section('title', 'Daftar Proyek')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="page active">

  {{-- Pesan error validasi (misal nama proyek kosong) --}}
  @if($errors->any())
      <div style="background:rgba(var(--danger-rgb),0.1); border:1px solid rgba(var(--danger-rgb),0.3); border-left:4px solid var(--danger); color:var(--text); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12px;">
          {{ $errors->first() }}
      </div>
  @endif

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
      <div>
          <h1>Daftar Proyek</h1>
          <p class="subtitle" style="margin:0;">Kelola seluruh proyek pembuatan website dalam satu halaman.</p>
      </div>
      <button class="btn" onclick="document.getElementById('formTambah').style.display='block'" style="display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="plus" style="width:16px; height:16px;"></i> Tambah Proyek
      </button>
  </div>

  <!-- KOTAK STATISTIK -->
  <div class="grid stats" style="grid-template-columns: repeat(3, 1fr); margin-top:0; margin-bottom: 24px;">
      <div class="card">
          <div class="stat-top">Total Proyek <span class="stat-icon"><i data-lucide="folder" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px;">{{ $totalProjects }}</div>
          <div class="stat-note">Semua proyek terdaftar</div>
      </div>
      <div class="card">
          <div class="stat-top">Selesai <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);"><i data-lucide="check-circle-2" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--success);">{{ $doneProjects }}</div>
          <div class="stat-note">Progres mencapai 100%</div>
      </div>
      <div class="card">
          <div class="stat-top">Berjalan / Pending <span class="stat-icon"><i data-lucide="clock" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--primary);">{{ $activeProjects }}</div>
          <div class="stat-note">Dalam proses pengerjaan</div>
      </div>
  </div>

  <!-- TABEL DAFTAR PROYEK -->
  <div class="table-wrap">
      <div style="padding: 16px 18px 8px 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <h3 style="margin:0; font-size:15px;">Semua Proyek</h3>
          <div style="position:relative;">
              <input type="text" id="searchProject" onkeyup="filterTable()" placeholder="Cari nama proyek..." style="padding:7px 12px 7px 32px; border:1px solid var(--line); border-radius:8px; font-size:11px; width:210px; background:var(--input-bg); color:var(--input-text); outline:none;">
              <i data-lucide="search" style="width:13px; height:13px; position:absolute; left:10px; top:50%; transform:translateY(-50%); color:var(--muted);"></i>
          </div>
      </div>

      <table style="margin-top:10px;">
          <thead>
              <tr>
                  <th style="padding: 10px 16px; font-size: 12px;">Nama Proyek</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Deskripsi</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Nilai Kontrak</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Deadline</th>
                  <th style="padding: 10px 16px; font-size: 12px; width: 18%;">Progres</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Status</th>
                  <th style="padding: 10px 16px; font-size: 12px;">Aksi</th>
              </tr>
          </thead>
          <tbody id="projectTable">
              @forelse($projects as $p)
              <tr style="transition:0.3s;" onmouseover="this.style.background='var(--surface-faint)'" onmouseout="this.style.background='transparent'">
                  <td style="padding: 10px 16px;">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div style="width:30px; height:30px; background:rgba(var(--primary-rgb),0.12); color:var(--primary); border-radius:8px; display:flex; align-items:center; justify-content:center;">
                              <i data-lucide="folder" style="width:14px; height:14px;"></i>
                          </div>
                          <b style="font-size:12px; color:var(--text);">{{ $p->nama_project }}</b>
                      </div>
                  </td>
                  <td style="padding: 10px 16px;">
                      <span style="color:var(--muted); font-size:11px;">
                          {{ strlen($p->deskripsi ?? '') > 5 ? $p->deskripsi : '-' }}
                      </span>
                  </td>
                  <td style="padding: 10px 16px;">
                      @if(($p->harga ?? 0) > 0)
                          <b style="font-size:11px; color:var(--text); display:block;">Rp {{ number_format($p->harga, 0, ',', '.') }}</b>
                          <span style="font-size:10px; color:var(--success);">Lunas: Rp {{ number_format($p->total_dibayar ?? 0, 0, ',', '.') }}</span>
                      @else
                          <span style="color:var(--muted); font-size:11px;">-</span>
                      @endif
                  </td>
                  <td style="padding: 10px 16px;">
                      <span style="color:var(--muted); font-size:11px; display:inline-flex; align-items:center; gap:5px;">
                          <i data-lucide="calendar" style="width:12px; height:12px;"></i> {{ \Carbon\Carbon::parse($p->deadline)->format('d M Y') }}
                      </span>
                  </td>
                  <td style="padding: 10px 16px;">
                      <div style="display:flex; justify-content:space-between; font-size:10px; color:var(--muted); margin-bottom:4px;">
                          <span>{{ $p->progress }}%</span>
                      </div>
                      <div class="bar" style="height:6px; background:var(--line); border-radius:10px; overflow:hidden;">
                          <i style="display:block; height:100%; width:{{ $p->progress }}%; background:{{ $p->progress == 100 ? 'rgb(var(--success-rgb))' : 'var(--primary)' }}; border-radius:10px; box-shadow: 0 0 10px {{ $p->progress == 100 ? 'rgba(var(--success-rgb), 0.4)' : 'rgba(var(--primary-rgb), 0.4)' }};"></i>
                      </div>
                  </td>
                  <td style="padding: 10px 16px;">
                      <span class="pill" style="background:{{ $p->status == 'Done' ? 'rgba(var(--success-rgb), 0.15)' : 'rgba(var(--primary-rgb), 0.1)' }}; color:{{ $p->status == 'Done' ? 'var(--success)' : 'var(--primary)' }}; padding:4px 10px; font-size:10px; border-radius:20px; font-weight:bold; border:1px solid {{ $p->status == 'Done' ? 'rgba(var(--success-rgb), 0.3)' : 'rgba(var(--primary-rgb), 0.2)' }};">
                          {{ $p->status }}
                      </span>
                  </td>
                  <td style="padding: 10px 16px;">
                      <div style="display:flex; align-items:center; gap:6px;">

                          {{-- TOMBOL EDIT PROYEK --}}
                          <button type="button"
                                  data-id="{{ $p->id_project }}"
                                  data-nama="{{ $p->nama_project }}"
                                  data-harga="{{ (int) ($p->harga ?? 0) }}"
                                  onclick="bukaEdit(this)"
                                  style="background:transparent; color:var(--primary); padding:4px 8px; font-size:10px; font-weight:bold; border:1px solid var(--primary); cursor:pointer; border-radius:4px; transition:0.3s;"
                                  onmouseover="this.style.background='var(--primary)'; this.style.color='var(--on-primary)';"
                                  onmouseout="this.style.background='transparent'; this.style.color='var(--primary)';">
                              Edit
                          </button>

                          <form id="formHapus-{{ $p->id_project }}" action="{{ route('admin.projects.destroy', $p->id_project) }}" method="POST" style="margin:0;">
                              @csrf
                              @method('DELETE')
                              <button type="button" onclick="konfirmasiHapus({{ $p->id_project }})" style="background:transparent; color:var(--danger); padding:4px 8px; font-size:10px; font-weight:bold; border:1px solid var(--danger); cursor:pointer; border-radius:4px; transition:0.3s;" onmouseover="this.style.background='var(--danger)'; this.style.color='var(--on-primary)';" onmouseout="this.style.background='transparent'; this.style.color='var(--danger)';">
                                  Hapus
                              </button>
                          </form>

                      </div>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="7" style="text-align:center; padding: 30px; color:var(--muted); font-size:12px;">
                      Belum ada proyek. Silakan tambah proyek baru.
                  </td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>

  <!-- Form Tambah Proyek (Pop-up) -->
  <div id="formTambah" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); padding:20px; z-index:999; backdrop-filter: blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:500px; margin:50px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Tambah Proyek Baru</h3>

          <form action="{{ route('admin.projects.store') }}" method="POST" autocomplete="off" class="form-grid">
              @csrf

              <div class="field full">
                  <label>Nama Client / Perusahaan</label>
                  <input type="text" name="nama_client" list="clientList" required placeholder="Ketik nama client baru atau pilih...">
                  <datalist id="clientList">
                      @foreach($clients as $c)
                          <option value="{{ $c->nama_client }}">{{ $c->nama_client }}</option>
                      @endforeach
                  </datalist>
              </div>

              <div class="field full">
                  <label>Email Client (Opsional)</label>
                  <input type="email" name="email_client" placeholder="Contoh: info@majujaya.com">
              </div>

              <div class="field full">
                  <label>No Telepon Client (Opsional)</label>
                  <input type="text" name="no_telepon_client" placeholder="Contoh: 08123456789">
              </div>

              <div class="field full">
                  <label>Alamat Client (Opsional)</label>
                  <textarea name="alamat_client" placeholder="Alamat lengkap perusahaan..."></textarea>
              </div>

              <div class="field full">
                  <label>Password Akun Client (Opsional)</label>
                  <input type="password" name="password_client" minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter agar client bisa login">
              </div>

              <div style="grid-column:1 / -1; height:1px; background:var(--line); margin:10px 0;"></div>

              <div class="field full">
                  <label>Nama Proyek</label>
                  <input type="text" name="nama_project" required placeholder="Contoh: Website Toko Online">
              </div>

              <div class="field full">
                  <label>Deskripsi Singkat</label>
                  <textarea name="deskripsi" placeholder="Jelaskan tujuan proyek ini..."></textarea>
              </div>

              <div class="field full">
                  <label>Nilai Kontrak / Paket Harga</label>
                  <input type="hidden" name="harga" id="addHargaInput" value="0">
                  <div class="choice-grid" id="addHargaGrid">
                      @php
                          $paketHarga = [
                              ['val' => '1500000', 'title' => 'Rp 1.500.000', 'sub' => 'Landing Page'],
                              ['val' => '3000000', 'title' => 'Rp 3.000.000', 'sub' => 'Company Profile'],
                              ['val' => '5000000', 'title' => 'Rp 5.000.000', 'sub' => 'Toko Online / UMKM'],
                              ['val' => '8000000', 'title' => 'Rp 8.000.000', 'sub' => 'Web App / Sistem'],
                              ['val' => '12000000', 'title' => 'Rp 12.000.000', 'sub' => 'Sistem Multi-Role'],
                              ['val' => '15000000', 'title' => 'Rp 15.000.000', 'sub' => 'Custom Enterprise'],
                          ];
                      @endphp
                      @foreach($paketHarga as $pk)
                          <button type="button" class="choice-card" data-value="{{ $pk['val'] }}" onclick="selectProjectChoice('addHargaInput', 'addHargaGrid', this)">
                              <b>{{ $pk['title'] }}</b>
                              <span>{{ $pk['sub'] }}</span>
                          </button>
                      @endforeach
                  </div>
              </div>

              <div class="field full">
                  <label>Deadline</label>
                  <input type="date" name="deadline" required>
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Proyek</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="document.getElementById('formTambah').style.display='none'">Batal</button>
              </div>
          </form>
      </div>
  </div>

  <!-- Form Edit Proyek (Pop-up) -->
  <div id="modalEdit" onclick="if(event.target === this) tutupEdit()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); padding:20px; z-index:999; backdrop-filter: blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:440px; margin:80px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Edit Proyek</h3>

          <form id="formEdit" method="POST" action="#" class="form-grid">
              @csrf
              @method('PUT')

              <div class="field full">
                  <label>Nama Proyek</label>
                  <input type="text" name="nama_project" id="editNama" required maxlength="255" placeholder="Masukkan nama proyek">
              </div>

              <div class="field full">
                  <label>Nilai Kontrak / Paket Harga</label>
                  <input type="hidden" name="harga" id="editHarga" value="0">
                  <div class="choice-grid" id="editHargaGrid">
                      @foreach($paketHarga as $pk)
                          <button type="button" class="choice-card" data-value="{{ $pk['val'] }}" onclick="selectProjectChoice('editHarga', 'editHargaGrid', this)">
                              <b>{{ $pk['title'] }}</b>
                              <span>{{ $pk['sub'] }}</span>
                          </button>
                      @endforeach
                  </div>
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Perubahan</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="tutupEdit()">Batal</button>
              </div>
          </form>
      </div>
  </div>
</section>

<script>
    function filterTable() {
        let input = document.getElementById("searchProject");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("projectTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 0; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName("td")[0];
            if (td) {
                let txtValue = td.textContent || td.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    // ===== EDIT NAMA PROYEK =====
    const urlUpdateTemplate = "{{ route('admin.projects.update', ':id') }}";

    function selectProjectChoice(inputId, gridId, btn) {
        document.getElementById(inputId).value = btn.dataset.value;
        document.querySelectorAll('#' + gridId + ' .choice-card').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
    }

    function bukaEdit(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const harga = String(btn.dataset.harga || 0);

        document.getElementById('formEdit').action = urlUpdateTemplate.replace(':id', id);
        document.getElementById('editNama').value = nama;
        document.getElementById('editHarga').value = harga;
        document.querySelectorAll('#editHargaGrid .choice-card').forEach(card => {
            card.classList.toggle('active', card.dataset.value === harga);
        });
        document.getElementById('modalEdit').style.display = 'block';

        const input = document.getElementById('editNama');
        input.focus();
        input.select();
    }

    function tutupEdit() {
        document.getElementById('modalEdit').style.display = 'none';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupEdit();
            document.getElementById('formTambah').style.display = 'none';
        }
    });

    // ===== HAPUS PROYEK =====
    function konfirmasiHapus(id) {
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';

        Swal.fire({
            title: 'Yakin mau hapus proyek ini?',
            text: "Semua data tugas dan client terkait akan ikut terhapus secara permanen!",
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
                document.getElementById('formHapus-' + id).submit();
            }
        })
    }

    document.addEventListener('DOMContentLoaded', function() {
        ['formTambah', 'modalEdit'].forEach(function (id) {
            const modal = document.getElementById(id);
            if (modal) {
                document.body.appendChild(modal);
            }
        });
    });
</script>
@endsection