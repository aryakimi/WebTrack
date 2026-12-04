@extends('layouts.app')
@section('title', 'Daftar Tugas')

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
          <h1>Daftar Semua Tugas</h1>
          <p class="subtitle" style="margin:0;">Pantau, ubah, dan kelola semua tugas yang telah ditetapkan ke anggota tim.</p>
      </div>
      <a href="{{ route('admin.tasks') }}" class="btn" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="plus" style="width:16px; height:16px;"></i> Tetapkan Tugas
      </a>
  </div>

  <!-- TABEL DAFTAR TUGAS -->
  <div class="table-wrap">
      <!-- TOOLBAR: PENCARIAN & FILTER TANGGAL -->
      <div style="padding: 18px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-bottom:1px solid var(--line);">
          <h3 style="margin:0; font-size:15px;">Semua Tugas ({{ $tasks->count() }})</h3>
          
          <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
              <div class="field" style="margin:0;">
                  <input type="date" id="filterDate" onchange="applyFilters()" style="padding:8px 12px; border:1px solid var(--line); background:var(--input-bg); color:var(--text); border-radius:8px; font-size:12px;">
              </div>
              <div style="position:relative;">
                  <input type="text" id="searchTask" onkeyup="applyFilters()" placeholder="Cari nama tugas..." style="padding:8px 12px 8px 34px; border:1px solid var(--line); background:var(--input-bg); color:var(--text); border-radius:8px; font-size:12px; width:210px; outline:none;">
                  <i data-lucide="search" style="width:14px; height:14px; position:absolute; left:10px; top:50%; transform:translateY(-50%); color:var(--muted);"></i>
              </div>
          </div>
      </div>

      <table style="margin-top:0;">
          <thead>
              <tr>
                  <th style="padding: 14px 20px;">Nama Tugas</th>
                  <th style="padding: 14px 20px;">Proyek</th>
                  <th style="padding: 14px 20px;">Penanggung Jawab</th>
                  <th style="padding: 14px 20px;">Deadline</th> 
                  <th style="padding: 14px 20px;">Prasyarat</th>
                  <th style="padding: 14px 20px;">Status</th>
                  <th style="padding: 14px 20px; text-align:right;">Aksi</th>
              </tr>
          </thead>
          <tbody id="taskTable">
              @forelse($tasks as $t)
              <tr data-date="{{ $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('Y-m-d') : '' }}" style="transition:0.3s;" onmouseover="this.style.background='var(--surface-faint)'" onmouseout="this.style.background='transparent'">
                  <td style="padding: 14px 20px;">
                      <div style="display:flex; align-items:center; gap:10px;">
                          <div style="width:28px; height:28px; background:rgba(var(--primary-rgb),0.12); color:var(--primary); border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                              <i data-lucide="check-square" style="width:14px; height:14px;"></i>
                          </div>
                          <div>
                              <b style="font-size:13px; color:var(--text); display:block;">{{ $t->nama_task }}</b>
                              <span style="font-size:10px; color:var(--muted);">Bobot: {{ (int) ($t->bobot ?? 10) }}</span>
                          </div>
                      </div>
                  </td>
                  <td style="padding: 14px 20px;">
                      <span style="color:var(--muted); font-size:12px;">{{ $t->project->nama_project ?? '-' }}</span>
                  </td>
                  <td style="padding: 14px 20px;">
                      <span style="font-weight:bold; font-size:12px; color:var(--primary);">{{ $t->member->nama_member ?? '-' }}</span>
                  </td>
                  <td style="padding: 14px 20px;">
                      <span style="color:var(--muted); font-size:12px; display:inline-flex; align-items:center; gap:5px;">
                          <i data-lucide="calendar" style="width:13px; height:13px;"></i> {{ $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('d M Y') : '-' }}
                      </span>
                  </td>
                  <td style="padding: 14px 20px;">
                      <span style="color:var(--muted); font-size:12px;">
                          {{ $t->prasyarat ?? '-' }}
                      </span>
                  </td>
                  <td style="padding: 14px 20px;">
                      @if($t->status_task == 'Done')
                          <span class="status done" style="padding:6px 12px; font-weight:bold;">Done</span>
                      @elseif($t->status_task == 'Review')
                          <span class="status review" style="padding:6px 12px; font-weight:bold;">Review</span>
                      @elseif($t->status_task == 'In Progress')
                          <span class="status progress" style="padding:6px 12px; font-weight:bold;">In Progress</span>
                      @else
                          <span class="status" style="padding:6px 12px; font-weight:bold;">To Do</span>
                      @endif
                  </td>
                  <td style="padding: 14px 20px; text-align:right;">
                      <div style="display:inline-flex; gap:6px; align-items:center;">
                          <button type="button"
                                  class="btn secondary"
                                  style="font-size:10px; padding:5px 9px;"
                                  data-action="{{ route('admin.tasks.update', $t->id_detail) }}"
                                  data-nama="{{ $t->nama_task }}"
                                  data-member="{{ $t->id_member }}"
                                  data-status="{{ $t->status_task }}"
                                  data-bobot="{{ (int) ($t->bobot ?? 10) }}"
                                  data-deadline="{{ $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('Y-m-d') : '' }}"
                                  data-prasyarat="{{ $t->prasyarat ?? '' }}"
                                  onclick="bukaEditTask(this)">
                              Edit
                          </button>

                          <form id="formHapusTask-{{ $t->id_detail }}" action="{{ route('admin.tasks.destroy', $t->id_detail) }}" method="POST" style="margin:0;">
                              @csrf
                              @method('DELETE')
                              <button type="button"
                                      data-id="{{ $t->id_detail }}"
                                      data-nama="{{ $t->nama_task }}"
                                      onclick="konfirmasiHapusTask(this)"
                                      style="background:transparent; color:var(--danger); padding:5px 9px; font-size:10px; font-weight:bold; border:1px solid var(--danger); cursor:pointer; border-radius:6px;">
                                  Hapus
                              </button>
                          </form>
                      </div>
                  </td>
              </tr>
              @empty
              <tr>
                  <td colspan="7" style="text-align:center; padding: 40px; color:var(--muted);">
                      Belum ada tugas yang ditetapkan.
                  </td>
              </tr>
              @endforelse
          </tbody>
      </table>
  </div>

  <!-- MODAL EDIT TUGAS -->
  <div id="modalEditTask" onclick="if(event.target === this) tutupEditTask()" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.75); padding:20px; z-index:999; backdrop-filter:blur(5px); overflow-y:auto;">
      <div class="card" style="max-width:500px; margin:50px auto; padding:30px;">
          <h3 style="margin-top:0; margin-bottom:20px; color:var(--text);">Edit Tugas</h3>

          <form id="formEditTask" method="POST" action="#" class="form-grid">
              @csrf
              @method('PUT')

              <div class="field full">
                  <label>Nama Tugas</label>
                  <input type="text" name="nama_task" id="editTaskNama" required maxlength="150">
              </div>

              <div class="field">
                  <label>Penanggung Jawab</label>
                  <select name="id_member" id="editTaskMember" required>
                      @foreach($members as $m)
                          <option value="{{ $m->id_member }}">{{ $m->nama_member }} ({{ $m->posisi }})</option>
                      @endforeach
                  </select>
              </div>

              <div class="field">
                  <label>Status Tugas</label>
                  <select name="status_task" id="editTaskStatus" required>
                      <option value="To Do">To Do</option>
                      <option value="In Progress">In Progress</option>
                      <option value="Review">Review</option>
                      <option value="Done">Done</option>
                  </select>
              </div>

              <div class="field">
                  <label>Deadline</label>
                  <input type="date" name="deadline" id="editTaskDeadline">
              </div>

              <div class="field">
                  <label>Bobot Tugas</label>
                  <select name="bobot" id="editTaskBobot">
                      <option value="5">5 (Ringan)</option>
                      <option value="10">10 (Standar)</option>
                      <option value="15">15 (Menengah)</option>
                      <option value="20">20 (Besar)</option>
                      <option value="30">30 (Kritis)</option>
                  </select>
              </div>

              <div class="field full">
                  <label>Prasyarat (Opsional)</label>
                  <input type="text" name="prasyarat" id="editTaskPrasyarat" placeholder="Nama tugas prasyarat (kosongkan jika tidak ada)">
              </div>

              <div class="field full" style="display:flex; gap:10px; margin-top:10px;">
                  <button type="submit" class="btn" style="flex:1;">Simpan Perubahan</button>
                  <button type="button" class="btn light" style="flex:1;" onclick="tutupEditTask()">Batal</button>
              </div>
          </form>
      </div>
  </div>
</section>

<script>
    function applyFilters() {
        const filter = document.getElementById("searchTask").value.toLowerCase();
        const selectedDate = document.getElementById("filterDate").value;
        const tr = document.getElementById("taskTable").getElementsByTagName("tr");

        for (let i = 0; i < tr.length; i++) {
            const td = tr[i].getElementsByTagName("td")[0];
            if (!td) continue;

            const txtValue = (td.textContent || td.innerText).toLowerCase();
            const taskDate = tr[i].getAttribute('data-date') || '';
            const matchesSearch = txtValue.indexOf(filter) > -1;
            const matchesDate = selectedDate === "" || taskDate === selectedDate;

            tr[i].style.display = (matchesSearch && matchesDate) ? "" : "none";
        }
    }

    function bukaEditTask(btn) {
        const d = btn.dataset;
        const bobotSelect = document.getElementById('editTaskBobot');
        const bobotVal = String(d.bobot || 10);
        if (![...bobotSelect.options].some(o => o.value === bobotVal)) {
            const opt = document.createElement('option');
            opt.value = bobotVal;
            opt.textContent = bobotVal;
            bobotSelect.appendChild(opt);
        }

        document.getElementById('formEditTask').action = d.action;
        document.getElementById('editTaskNama').value = d.nama;
        document.getElementById('editTaskMember').value = d.member;
        document.getElementById('editTaskStatus').value = d.status;
        document.getElementById('editTaskDeadline').value = d.deadline || '';
        bobotSelect.value = bobotVal;
        document.getElementById('editTaskPrasyarat').value = d.prasyarat || '';
        document.getElementById('modalEditTask').style.display = 'block';
    }

    function tutupEditTask() {
        document.getElementById('modalEditTask').style.display = 'none';
    }

    function konfirmasiHapusTask(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';

        Swal.fire({
            title: 'Hapus Tugas "' + nama + '"?',
            text: 'Progres proyek terkait akan otomatis dihitung ulang.',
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
                document.getElementById('formHapusTask-' + id).submit();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupEditTask();
    });

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('modalEditTask');
        if (modal) document.body.appendChild(modal);
    });
</script>
@endsection
