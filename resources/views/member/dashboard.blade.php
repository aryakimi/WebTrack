@extends('layouts.app')
@section('title', 'Tugas Saya (Kanban)')

@section('content')
<!-- Panggil Library SortableJS untuk Drag & Drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<section class="page active">
  <h1>Papan Tugas (Kanban)</h1>
  <p class="subtitle">Geser kartu tugas ke kanan untuk mengubah status secara otomatis.</p>

  <!-- STATISTIK PERSONAL -->
  <div class="grid stats" style="grid-template-columns: repeat(4, 1fr); margin-top:0; margin-bottom: 24px;">
      <div class="card">
          <div class="stat-top">Total Tugas <span class="stat-icon"><i data-lucide="layers" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px;">{{ $totalTasks }}</div>
          <div class="stat-note">Semua tugas Anda</div>
      </div>
      <div class="card">
          <div class="stat-top">Selesai (Done) <span class="stat-icon" style="color:var(--success); background:rgba(var(--success-rgb),0.12); border-color:rgba(var(--success-rgb),0.25);"><i data-lucide="check-circle-2" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--success);">{{ $doneTasks }}</div>
          <div class="stat-note">Tugas terselesaikan</div>
      </div>
      <div class="card">
          <div class="stat-top">Sedang Dikerjakan <span class="stat-icon" style="color:var(--warn); background:rgba(255,176,32,0.12); border-color:rgba(255,176,32,0.28);"><i data-lucide="clock" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--warn);">{{ $pendingTasks }}</div>
          <div class="stat-note">Belum selesai</div>
      </div>
      <div class="card">
          <div class="stat-top">Terlambat (Overdue) <span class="stat-icon" style="color:var(--danger); background:rgba(var(--danger-rgb),0.12); border-color:rgba(var(--danger-rgb),0.28);"><i data-lucide="alert-circle" style="width:16px; height:16px;"></i></span></div>
          <div class="stat-num" style="font-size:22px; color:var(--danger);">{{ $overdueTasks }}</div>
          <div class="stat-note">Melewati deadline</div>
      </div>
  </div>

  <!-- INFO SISTEM -->
  <div class="kb-notice">
    <span class="kb-notice-icon">i</span>
    <div><b>Info Sistem:</b> Anda tidak bisa memindahkan tugas jika prasyaratnya belum selesai atau waktu sudah habis.</div>
  </div>

  <!-- KANBAN BOARD GRID -->
  <div class="kanban-board" id="kanbanBoard">

      @php
          $columns = [
              'To Do'       => ['label' => 'To Do',       'accent' => 'var(--col-todo)'],
              'In Progress' => ['label' => 'In Progress', 'accent' => 'var(--primary)'],
              'Review'      => ['label' => 'Review',      'accent' => 'var(--info)'],
              'Done'        => ['label' => 'Done',        'accent' => 'var(--success)'],
          ];
      @endphp

      @foreach($columns as $statusKey => $col)
      <div class="kb-col" style="--accent: {{ $col['accent'] }};">

          <!-- Header Kolom -->
          <div class="kb-col-head">
              <h3>{{ $col['label'] }}</h3>
              <span class="kb-count">{{ $myTasks->where('status_task', $statusKey)->count() }}</span>
          </div>

          <!-- Area Kartu (Tempat Drop) -->
          <div class="kanban-column" data-status="{{ $statusKey }}">

              @foreach($myTasks->where('status_task', $statusKey) as $t)
                  @php
                      // Cek Waktu Habis (Overdue)
                      $isOverdue = \Carbon\Carbon::parse($t->deadline)->endOfDay()->isPast() && $t->status_task != 'Done';

                      // Cek Prasyarat (Task Dependency dalam proyek yang sama)
                      $isLocked = false;
                      if ($t->prasyarat) {
                          $prasTask = \App\Models\Task::where('id_project', $t->id_project)
                                                      ->where('nama_task', $t->prasyarat)
                                                      ->first();
                          if ($prasTask && $prasTask->status_task !== 'Done') {
                              $isLocked = true;
                          }
                      }

                      $dragClass = ($isLocked || $isOverdue) ? '' : 'draggable-card';
                      $stateClass = ($isLocked || $isOverdue) ? 'is-blocked' : '';
                  @endphp

                  <!-- Kartu Tugas -->
                  <div class="kanban-card {{ $dragClass }} {{ $stateClass }}" data-id="{{ $t->id_detail }}">

                      <b class="kb-title">{{ $t->nama_task }}</b>

                      <div class="kb-project" style="display:flex; align-items:center; gap:5px;">
                          <i data-lucide="folder" style="width:12px; height:12px;"></i> {{ $t->project->nama_project ?? '-' }}
                      </div>

                      <div class="kb-meta">
                          <small class="kb-date {{ $isOverdue ? 'late' : '' }}" style="display:inline-flex; align-items:center; gap:4px;">
                              <i data-lucide="calendar" style="width:12px; height:12px;"></i> {{ \Carbon\Carbon::parse($t->deadline)->format('d M') }}
                              @if($isOverdue) (Telat) @endif
                          </small>

                          @if($isLocked)
                              <span class="kb-badge" style="display:inline-flex; align-items:center; gap:4px;"><i data-lucide="lock" style="width:10px; height:10px;"></i> Prasyarat</span>
                          @elseif($isOverdue)
                              <span class="kb-badge" style="display:inline-flex; align-items:center; gap:4px;"><i data-lucide="clock" style="width:10px; height:10px;"></i> Habis</span>
                          @endif
                      </div>
                  </div>
              @endforeach
          </div>
      </div>
      @endforeach

  </div>

  <!-- AKTIVITAS PROYEK TERBARU -->
  <div class="card" style="margin-top: 24px; padding: 20px;">
      <h3 style="font-size: 16px; margin-bottom: 16px;">Aktivitas Terbaru di Proyek Anda</h3>
      <div style="display: flex; flex-direction: column; gap: 12px;">
          @forelse($recentActivities as $act)
          <div style="display: flex; align-items: flex-start; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--line);">
              <div style="width: 32px; height: 32px; background: rgba(var(--primary-rgb), 0.1); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; flex-shrink: 0;">
                  {{ substr($act->member->nama_member ?? '?', 0, 2) }}
              </div>
              <div>
                  <div style="font-size: 13px; color: var(--text);">
                      <b>{{ $act->member->nama_member ?? 'Seseorang' }}</b> memperbarui tugas <b>"{{ $act->nama_task }}"</b>
                      menjadi <span style="color: var(--primary); font-weight: bold;">{{ $act->status_task }}</span>.
                  </div>
                  <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">
                      Proyek: {{ $act->project->nama_project ?? '-' }} • {{ $act->updated_at->diffForHumans() }}
                  </div>
              </div>
          </div>
          @empty
          <div class="muted" style="font-size: 12px;">Belum ada aktivitas terbaru.</div>
          @endforelse
      </div>
  </div>

</section>

<!-- TOAST NOTIFICATION UNTUK KANBAN -->
<div id="kanbanToast" class="kb-toast">
    <div class="kb-toast-icon">
        <i data-lucide="check-circle" width="20"></i>
    </div>
    <span id="toastText">Status tugas berhasil disimpan!</span>
</div>

<!-- SCRIPT DRAG & DROP & TOAST LOGIC -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toastEl = document.getElementById('kanbanToast');
        if (toastEl) {
            document.body.appendChild(toastEl);
        }
        const board = document.getElementById('kanbanBoard');
        const columns = document.querySelectorAll('.kanban-column');

        columns.forEach(column => {
            new Sortable(column, {
                group: 'shared',
                animation: 200,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                draggable: '.draggable-card',
                onStart: function () {
                    board.classList.add('is-dragging');
                },
                onEnd: function (evt) {
                    board.classList.remove('is-dragging');

                    const taskId = evt.item.getAttribute('data-id');
                    const newStatus = evt.to.getAttribute('data-status');
                    const oldStatus = evt.from.getAttribute('data-status');

                    if (newStatus === oldStatus) return;

                    evt.item.style.opacity = '0.5';
                    evt.item.style.pointerEvents = 'none';

                    fetch(`/member/tasks/update-kanban/${taskId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ status: newStatus })
                    })
                    .then(async response => {
                        const text = await response.text(); // Baca teks asli dari server

                        // Kalau server ngasih response error (400an atau 500an)
                        if (!response.ok) {
                            if (response.status === 403) {
                                // Error karena prasyarat terkunci
                                try {
                                    const data = JSON.parse(text);
                                    throw new Error(data.message);
                                } catch (e) {
                                    throw new Error("Tugas terkunci! Selesaikan prasyaratnya.");
                                }
                            }
                            // Kalau 500, throw pesan error 500
                            throw new Error(`Server Error (${response.status}). Cek Console (F12) untuk detail.`);
                        }

                        // Kalau aman, parse JSON
                        return JSON.parse(text);
                    })
                    .then(data => {
                        if (!data.success) {
                            alert(data.message || 'Gagal memindahkan tugas!');
                            window.location.reload();
                            return;
                        }

                        const toast = document.getElementById('kanbanToast');
                        const toastText = document.getElementById('toastText');

                        let message = "";
                        let accent = 'var(--col-todo)';

                        if (newStatus === 'To Do') {
                            message = "Tugas dikembalikan ke To Do.";
                            accent = 'var(--col-todo)';
                        } else if (newStatus === 'In Progress') {
                            message = "Tugas mulai dikerjakan (In Progress).";
                            accent = 'var(--primary)';
                        } else if (newStatus === 'Review') {
                            message = "Tugas dikirim untuk di-Review.";
                            accent = 'var(--info)';
                        } else if (newStatus === 'Done') {
                            message = "Mantap! Tugas berhasil diselesaikan (Done).";
                            accent = 'var(--success)';
                        }

                        toastText.innerText = message;
                        toast.style.setProperty('--toast-accent', accent);

                        toast.style.display = 'flex';
                        setTimeout(() => { toast.style.transform = 'translateY(0)'; }, 50);

                        setTimeout(() => {
                            toast.style.transform = 'translateY(-150%)';
                            setTimeout(() => {
                                toast.style.display = 'none';
                                window.location.reload();
                            }, 300);
                        }, 1500);
                    })
                    .catch(error => {
                        console.error('Detail Error:', error);
                        alert(error.message); // Bakal nampilin pesan aslinya

                        // Balikin posisi kartu kalau gagal (Opsional, biar UI gak berantakan)
                        window.location.reload();
                    });
                }
            });
        });
    });
</script>

<style>
    /* ===== Warna tambahan khusus kanban (ngikutin tema) ===== */
    :root,
    [data-theme="dark"] {
        --warn: #ffb020;
        --info: #60a5fa;
        --col-todo: #8b8b8b;
        --col-bg: rgba(26, 26, 26, 0.45);
        --kb-card-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        --kb-card-shadow-hover: 0 8px 15px rgba(0, 0, 0, 0.3);
    }
    [data-theme="light"] {
        --warn: #b45309;
        --info: #2563eb;
        --col-todo: #a8a29e;
        --col-bg: rgba(28, 25, 23, 0.04);
        --kb-card-shadow: 0 1px 2px rgba(28, 25, 23, 0.06), 0 2px 6px rgba(28, 25, 23, 0.04);
        --kb-card-shadow-hover: 0 6px 16px rgba(28, 25, 23, 0.12);
    }

    /* ===== Banner info ===== */
    .kb-notice {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding: 13px 16px;
        border-radius: 12px;
        font-size: 12px;
        color: var(--text);
        background: rgba(var(--primary-rgb), 0.07);
        border: 1px solid rgba(var(--primary-rgb), 0.25);
    }
    .kb-notice b { color: var(--primary); }
    .kb-notice-icon {
        width: 22px; height: 22px; flex-shrink: 0;
        display: grid; place-items: center;
        border-radius: 50%;
        background: var(--primary);
        color: var(--on-primary);
        font-size: 12px; font-weight: 800; font-style: italic;
        font-family: 'Manrope', sans-serif;
    }

    /* ===== Board & kolom ===== */
    .kanban-board {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        align-items: start;
    }
    .kb-col {
        background: var(--col-bg);
        border: 1px solid var(--line);
        border-top: 3px solid var(--accent);
        border-radius: 14px;
        padding: 14px;
    }
    .kb-col-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding: 2px 2px 12px;
        border-bottom: 1px solid var(--line);
    }
    .kb-col-head h3 {
        margin: 0;
        font-size: 13px;
        font-weight: 800;
        color: var(--text);
        font-family: 'Manrope', sans-serif;
    }
    .kb-count {
        min-width: 24px;
        text-align: center;
        padding: 2px 8px;
        font-size: 10px;
        font-weight: 800;
        border-radius: 20px;
        color: var(--accent);
        background: var(--surface);
        border: 1px solid var(--accent);
    }

    .kanban-column {
        min-height: 420px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 4px;
        border-radius: 10px;
        border: 1.5px dashed transparent;
        transition: border-color 0.2s, background 0.2s;
    }
    /* Teks kosong saat kolom nggak ada kartu */
    .kanban-column:empty::before {
        content: "Belum ada tugas";
        margin: auto;
        font-size: 11px;
        color: var(--muted);
        opacity: 0.7;
    }
    /* Highlight semua area drop saat kartu lagi diseret */
    .kanban-board.is-dragging .kanban-column {
        border-color: rgba(var(--primary-rgb), 0.35);
        background: rgba(var(--primary-rgb), 0.04);
    }

    /* ===== Kartu tugas ===== */
    .kanban-card {
        background: var(--card-bg);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 14px;
        cursor: grab;
        box-shadow: var(--kb-card-shadow);
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }
    .kanban-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kb-card-shadow-hover);
        border-color: rgba(var(--primary-rgb), 0.35);
    }
    .kanban-card.is-blocked {
        cursor: not-allowed;
        border-left: 3px solid var(--danger);
    }
    .kanban-card.is-blocked:hover {
        transform: none;
        box-shadow: var(--kb-card-shadow);
        border-color: var(--line);
        border-left-color: var(--danger);
    }
    .kb-title {
        display: block;
        font-size: 13px;
        color: var(--text);
        line-height: 1.4;
    }
    .kb-project {
        font-size: 11px;
        color: var(--muted);
        margin-top: 8px;
    }
    .kb-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
        gap: 8px;
    }
    .kb-date {
        color: var(--muted);
        font-weight: 700;
        font-size: 11px;
    }
    .kb-date.late { color: var(--danger); }
    .kb-badge {
        padding: 2px 7px;
        font-size: 9px;
        font-weight: 700;
        border-radius: 20px;
        white-space: nowrap;
        color: var(--danger-text);
        background: rgba(var(--danger-rgb), 0.12);
        border: 1px solid rgba(var(--danger-rgb), 0.3);
    }

    /* ===== Efek saat diseret ===== */
    .sortable-ghost {
        opacity: 0.45;
        background: rgba(var(--primary-rgb), 0.1) !important;
        border: 1px dashed var(--primary) !important;
    }
    .sortable-chosen {
        box-shadow: var(--kb-card-shadow-hover);
        border-color: var(--primary);
    }

    /* ===== Toast ===== */
    .kb-toast {
        --toast-accent: var(--success);
        display: none;
        position: fixed;
        top: 30px;
        right: 30px;
        align-items: center;
        gap: 15px;
        padding: 16px 24px;
        border-radius: 10px;
        background: var(--toast-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--line);
        border-left: 4px solid var(--toast-accent);
        box-shadow: var(--shadow-dropdown);
        z-index: 9999;
        color: var(--text);
        font-size: 13px;
        font-weight: 500;
        transform: translateY(-150%);
        transition: transform 0.5s ease;
    }
    .kb-toast-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 50%;
        color: var(--toast-accent);
        background: var(--surface);
    }

    /* ===== Responsif ===== */
    @@media (max-width: 1100px) {
        .kanban-board { grid-template-columns: repeat(2, 1fr); }
    }
    @@media (max-width: 620px) {
        .kanban-board { grid-template-columns: 1fr; }
    }
</style>
@endsection