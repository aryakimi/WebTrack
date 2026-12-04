@extends('layouts.app')
@section('title', 'Anggota Tim')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="page active">
  @if($errors->any())
      <div style="background:rgba(var(--danger-rgb),0.1); border:1px solid rgba(var(--danger-rgb),0.3); border-left:4px solid var(--danger); color:var(--text); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12px;">
          {{ $errors->first() }}
      </div>
  @endif

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
      <div>
          <h1>Anggota Tim</h1>
          <p class="subtitle" style="margin:0;">Kenali peran, keahlian, dan kapasitas setiap anggota tim.</p>
      </div>
      <button class="btn" onclick="document.getElementById('formTambah').style.display='block'" style="display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="user-plus" style="width:16px; height:16px;"></i> Tambah Anggota
      </button>
  </div>
  
  <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
      @forelse($members as $m)
      @php
          $memberSkill = $m->skills->pluck('nama_skill')->implode(', ');
      @endphp
      <div class="card">
          <div style="display:flex; align-items:center; gap:12px;">
              <div class="avatar" style="width:45px; height:45px; font-size:16px;">
                  @if($m->foto)
                      <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nama_member }}">
                  @else
                      {{ strtoupper(substr($m->nama_member, 0, 2)) }}
                  @endif
              </div>
              <div style="min-width:0; flex:1;">
                  <b style="font-size:15px; color:var(--text); display:block;">{{ $m->nama_member }}</b>
                  <div class="muted" style="margin-top:2px;">{{ $m->email }}</div>
              </div>
              <span class="pill">{{ $m->posisi }}</span>
          </div>

          <div class="project-row" style="margin-top:20px;">
              <span class="muted">Keahlian / Skill</span>
              <b style="font-size:12px; color:var(--text);">
                  {{ $memberSkill ?: $m->posisi }}
              </b> 
          </div>

          <div class="project-row" style="margin-top:10px;">
              <span class="muted">Status Akun</span>
              <span class="pill" style="padding:2px 8px; background:{{ $m->status === 'Aktif' ? 'rgba(var(--success-rgb),0.14)' : 'rgba(var(--danger-rgb),0.12)' }}; color:{{ $m->status === 'Aktif' ? 'var(--success)' : 'var(--danger)' }}; border-color:{{ $m->status === 'Aktif' ? 'rgba(var(--success-rgb),0.3)' : 'rgba(var(--danger-rgb),0.3)' }};">
                  {{ $m->status }}
              </span>
          </div>
          
          <div class="project-row" style="margin-top:10px;">
              <span class="muted">Workload</span>
              <b style="font-size:12px; color:{{ $m->workload >= 75 ? 'var(--primary)' : 'var(--success)' }};">
                  {{ $m->workload }}%
              </b>
          </div>
          
          <div class="bar" style="height:8px; margin-top:8px; background:var(--line); border-radius:10px; overflow:hidden;">
              <i style="display:block; height:100%; width:{{ $m->workload }}%; background:{{ $m->workload >= 75 ? 'var(--primary)' : 'var(--success)' }}; border-radius:10px;"></i>
          </div>

          <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px; padding-top:12px; border-top:1px solid var(--line);">
              <button type="button"
                      class="btn secondary"
                      style="font-size:11px; padding:6px 12px; display:inline-flex; align-items:center; gap:5px;"
                      data-action="{{ route('admin.team.update', $m->id_member) }}"
                      data-nama="{{ $m->nama_member }}"
                      data-email="{{ $m->email }}"
                      data-posisi="{{ $m->posisi }}"
                      data-status="{{ $m->status }}"
                      data-skill="{{ $memberSkill }}"
                      onclick="bukaEditMember(this)">
                  <i data-lucide="pencil" style="width:12px; height:12px;"></i> Edit
              </button>

              <form id="formHapusMember-{{ $m->id_member }}" action="{{ route('admin.team.destroy', $m->id_member) }}" method="POST" style="margin:0;">
                  @csrf
                  @method('DELETE')
                  <button type="button"
                          data-id="{{ $m->id_member }}"
                          data-nama="{{ $m->nama_member }}"
                          onclick="konfirmasiHapusMember(this)"
                          style="background:transparent; color:var(--danger); padding:6px 12px; font-size:11px; font-weight:700; border:1px solid var(--danger); cursor:pointer; border-radius:9px; display:inline-flex; align-items:center; gap:5px;">
                      <i data-lucide="trash-2" style="width:12px; height:12px;"></i> Hapus
                  </button>
              </form>
          </div>
      </div>
      @empty
      <div class="empty" style="grid-column:1/-1; padding:30px; text-align:center; color:var(--muted);">
          Belum ada data anggota tim. Silakan tambah anggota baru.
      </div>
      @endforelse
  </div>

  <!-- MODAL TAMBAH ANGGOTA -->
  <div id="formTambah" onclick="if(event.target === this) this.style.display='none'" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); backdrop-filter:blur(5px); padding:20px; z-index:999; overflow-y:auto;">
      <div class="card" style="max-width:500px; margin:50px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Tambah Anggota Tim Baru</h3>
          
          <form action="{{ route('admin.team.store') }}" method="POST" autocomplete="off" class="form-grid">
              @csrf
              <div class="field full">
                  <label>Nama Lengkap</label>
                  <input type="text" name="nama_member" required autocomplete="off" placeholder="Contoh: Raka Saputra">
              </div>
              
              <div class="field full">
                  <label>Email</label>
                  <input type="email" name="email" required autocomplete="off" placeholder="Contoh: raka@webtrack.com">
              </div>
              
              <div class="field">
                  <label>Posisi / Keahlian</label>
                  <select name="posisi" required>
                      <option value="">-- Pilih Keahlian --</option>
                      <option value="Frontend">Frontend Developer</option>
                      <option value="Backend">Backend Developer</option>
                      <option value="UI/UX">UI/UX Designer</option>
                      <option value="Testing">QA Tester</option>
                  </select>
              </div>

              <div class="field">
                  <label>Skill Tambahan (Opsional)</label>
                  <input type="text" name="nama_skill" placeholder="Contoh: Laravel, React, Figma">
              </div>
              
              <div class="field full">
                  <label>Password</label>
                  <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 6 karakter">
              </div>
              
              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Anggota</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="document.getElementById('formTambah').style.display='none'">Batal</button>
              </div>
          </form>
      </div>
  </div>

  <!-- MODAL EDIT ANGGOTA -->
  <div id="modalEditMember" onclick="if(event.target === this) tutupEditMember()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); backdrop-filter:blur(5px); padding:20px; z-index:999; overflow-y:auto;">
      <div class="card" style="max-width:500px; margin:50px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Edit Anggota Tim</h3>

          <form id="formEditMember" method="POST" action="#" autocomplete="off" class="form-grid">
              @csrf
              @method('PUT')

              <div class="field full">
                  <label>Nama Lengkap</label>
                  <input type="text" name="nama_member" id="editMemberNama" required>
              </div>

              <div class="field full">
                  <label>Email</label>
                  <input type="email" name="email" id="editMemberEmail" required>
              </div>

              <div class="field">
                  <label>Posisi / Keahlian</label>
                  <select name="posisi" id="editMemberPosisi" required>
                      <option value="Frontend">Frontend Developer</option>
                      <option value="Backend">Backend Developer</option>
                      <option value="UI/UX">UI/UX Designer</option>
                      <option value="Testing">QA Tester</option>
                  </select>
              </div>

              <div class="field">
                  <label>Status Akun</label>
                  <select name="status" id="editMemberStatus" required>
                      <option value="Aktif">Aktif</option>
                      <option value="Nonaktif">Nonaktif</option>
                  </select>
              </div>

              <div class="field full">
                  <label>Skill Tambahan (Opsional)</label>
                  <input type="text" name="nama_skill" id="editMemberSkill" placeholder="Contoh: Laravel, React, Figma">
              </div>

              <div class="field full">
                  <label>Reset Password Baru (Opsional)</label>
                  <input type="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengubah password">
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Perubahan</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="tutupEditMember()">Batal</button>
              </div>
          </form>
      </div>
  </div>
</section>

<script>
    function bukaEditMember(btn) {
        const d = btn.dataset;
        const posSelect = document.getElementById('editMemberPosisi');
        if (![...posSelect.options].some(o => o.value === d.posisi)) {
            const opt = document.createElement('option');
            opt.value = d.posisi;
            opt.textContent = d.posisi;
            posSelect.appendChild(opt);
        }

        document.getElementById('formEditMember').action = d.action;
        document.getElementById('editMemberNama').value = d.nama;
        document.getElementById('editMemberEmail').value = d.email;
        posSelect.value = d.posisi;
        document.getElementById('editMemberStatus').value = d.status || 'Aktif';
        document.getElementById('editMemberSkill').value = d.skill || '';
        document.getElementById('modalEditMember').style.display = 'block';
    }

    function tutupEditMember() {
        document.getElementById('modalEditMember').style.display = 'none';
    }

    function konfirmasiHapusMember(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';

        Swal.fire({
            title: 'Hapus Anggota ' + nama + '?',
            text: 'Data akun dan skill anggota ini akan dihapus permanen.',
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
                document.getElementById('formHapusMember-' + id).submit();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.getElementById('formTambah').style.display = 'none';
            tutupEditMember();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        ['formTambah', 'modalEditMember'].forEach(function (id) {
            const modal = document.getElementById(id);
            if (modal) {
                document.body.appendChild(modal);
            }
        });
    });
</script>
@endsection
