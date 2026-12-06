@extends('layouts.app')
@section('title', 'Pembagian Tugas')

@section('content')
<section class="page active">
  @if($errors->any())
      <div style="background:rgba(var(--danger-rgb),0.1); border:1px solid rgba(var(--danger-rgb),0.3); border-left:4px solid var(--danger); color:var(--text); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12px;">
          {{ $errors->first() }}
      </div>
  @endif

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
      <div>
          <h1>Pembagian Tugas</h1>
          <p class="subtitle" style="margin:0;">Tetapkan pekerjaan ke anggota yang tepat berdasarkan skill, workload, dan prasyarat tugas.</p>
      </div>
      <a href="{{ route('admin.all-tasks') }}" class="btn secondary" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
          <i data-lucide="clipboard-list" style="width:15px; height:15px;"></i> Lihat Semua Tugas
      </a>
  </div>

  <div class="grid two" style="align-items:start;">
      <!-- KOLOM KIRI: FORM PEMBAGIAN TUGAS -->
      <div class="card">
          <div class="section-head">
              <h3>Form Pembagian Tugas</h3>
              <span class="pill">Task Assignment</span>
          </div>

          <form action="{{ route('admin.tasks.store') }}" method="POST" class="form-grid">
              @csrf

              <div class="field full">
                  <label>Pilih Proyek</label>
                  <select name="id_project" id="projectDropdown" required>
                      <option value="">-- Pilih Proyek --</option>
                      @foreach($projects as $p)
                          <option value="{{ $p->id_project }}">{{ $p->nama_project }}</option>
                      @endforeach
                  </select>
              </div>

              <div class="field full">
                  <label>Nama Tugas</label>
                  <input type="text" name="nama_task" required placeholder="Contoh: Membuat halaman checkout & integrasi API">
              </div>

              <div class="field full">
                  <label>Kategori Skill yang Dibutuhkan</label>
                  <div class="choice-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));" id="skillChoiceGrid">
                      <button type="button" class="choice-card" data-skill="Frontend" onclick="selectSkillCard(this)">
                          <i data-lucide="layout" style="width:14px; height:14px; color:var(--primary);"></i>
                          <b>Frontend</b>
                      </button>
                      <button type="button" class="choice-card" data-skill="Backend" onclick="selectSkillCard(this)">
                          <i data-lucide="server" style="width:14px; height:14px; color:var(--primary);"></i>
                          <b>Backend</b>
                      </button>
                      <button type="button" class="choice-card" data-skill="UI/UX" onclick="selectSkillCard(this)">
                          <i data-lucide="palette" style="width:14px; height:14px; color:var(--primary);"></i>
                          <b>UI/UX</b>
                      </button>
                      <button type="button" class="choice-card" data-skill="Testing" onclick="selectSkillCard(this)">
                          <i data-lucide="shield-check" style="width:14px; height:14px; color:var(--primary);"></i>
                          <b>Testing</b>
                      </button>
                  </div>
              </div>

              <div class="field full">
                  <label>Pilih Anggota Tim</label>
                  <input type="hidden" name="id_member" id="selectedMemberInput" required>
                  <div id="memberCardsContainer" class="choice-grid">
                      <div class="muted" style="grid-column:1 / -1; padding:14px; border:1px dashed var(--line); border-radius:10px; text-align:center;">
                          Pilih kategori skill di atas untuk menampilkan anggota yang sesuai.
                      </div>
                  </div>
              </div>

              <div class="field full">
                  <label>Prasyarat (Task Dependency)</label>
                  <select name="prasyarat" id="prasyaratDropdown">
                      <option value="">Tidak ada prasyarat</option>
                  </select>
                  <div class="hint">Deadline tugas otomatis mengikuti deadline proyek. Tugas yang memiliki prasyarat akan terkunci sampai prasyaratnya berstatus Done.</div>
              </div>

              <div class="field full" style="margin-top:4px;">
                  <button class="btn" type="submit" style="width:100%; display:inline-flex; align-items:center; justify-content:center; gap:8px;">
                      <i data-lucide="send" style="width:15px; height:15px;"></i> Tetapkan Tugas
                  </button>
              </div>
          </form>
      </div>

      <!-- KOLOM KANAN: SMART RECOMMENDATION -->
      <div class="card">
          <div class="section-head">
              <h3>Smart Recommendation</h3>
              <span class="pill">Skill &amp; Workload</span>
          </div>
          <div id="skillRecommendation" style="padding:18px; border-radius:12px; background:var(--surface); border:1px solid var(--line); font-size:12px; color:var(--muted); line-height:1.6;">
              Pilih kategori skill di sebelah kiri untuk melihat rekomendasi anggota terbaik berdasarkan kecocokan keahlian dan beban kerja saat ini.
          </div>
      </div>
  </div>
</section>

<script>
    const membersData = @json($members);
    const allTasks = @json($tasks);

    function selectSkillCard(btn) {
        const selectedSkill = btn.dataset.skill;
        document.querySelectorAll('#skillChoiceGrid .choice-card').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        const container = document.getElementById('memberCardsContainer');
        const hiddenInput = document.getElementById('selectedMemberInput');
        const recommendationBox = document.getElementById('skillRecommendation');

        const filteredMembers = membersData.filter(m =>
            (m.posisi || '').toLowerCase().includes(selectedSkill.toLowerCase()) ||
            (m.skill && m.skill.toLowerCase().includes(selectedSkill.toLowerCase()))
        ).sort((a, b) => (a.workload || 0) - (b.workload || 0));

        if (filteredMembers.length === 0) {
            hiddenInput.value = '';
            container.innerHTML = `<div class="muted" style="grid-column:1 / -1; padding:14px; border:1px dashed var(--line); border-radius:10px; text-align:center;">Belum ada anggota tim dengan keahlian <b>${selectedSkill}</b>.</div>`;
            recommendationBox.innerHTML = `Belum ada anggota tim yang memiliki keahlian <b>${selectedSkill}</b>.`;
            return;
        }

        container.innerHTML = '';
        filteredMembers.forEach((m, idx) => {
            const isBest = idx === 0;
            const wl = Number(m.workload || 0);
            const wlColor = wl >= 75 ? 'var(--primary)' : 'var(--success)';
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'choice-card' + (isBest ? ' active' : '');
            card.dataset.value = m.id_member;
            card.onclick = function () {
                hiddenInput.value = m.id_member;
                container.querySelectorAll('.choice-card').forEach(c => c.classList.remove('active'));
                card.classList.add('active');
            };
            card.innerHTML = `
                <div style="display:flex; justify-content:space-between; width:100%; align-items:center; gap:6px;">
                    <b>${m.nama_member}</b>
                    <span style="font-size:10px; font-weight:700; color:${wlColor};">${wl}%</span>
                </div>
                <span>${m.posisi}${m.skill ? ' · ' + m.skill : ''}</span>
            `;
            container.appendChild(card);
        });

        const bestMatch = filteredMembers[0];
        hiddenInput.value = bestMatch.id_member;
        const bestWl = Number(bestMatch.workload || 0);

        recommendationBox.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <div>
                    <b style="font-size:14px; color:var(--text); display:block;">${bestMatch.nama_member}</b>
                    <span class="muted">${bestMatch.posisi}${bestMatch.skill ? ' · ' + bestMatch.skill : ''}</span>
                </div>
                <span class="pill">Rekomendasi Terbaik</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:11px; margin-bottom:5px;">
                <span class="muted">Workload Saat Ini</span>
                <b style="color:${bestWl >= 75 ? 'var(--primary)' : 'var(--success)'};">${bestWl}%</b>
            </div>
            <div class="bar" style="height:7px; margin-top:0;">
                <i style="width:${bestWl}%; background:${bestWl >= 75 ? 'var(--primary)' : 'var(--success)'};"></i>
            </div>
        `;
    }

    document.getElementById('projectDropdown').addEventListener('change', function() {
        const selectedProjectId = this.value;
        const prasyaratDropdown = document.getElementById('prasyaratDropdown');

        prasyaratDropdown.innerHTML = '<option value="">Tidak ada prasyarat</option>';

        if (selectedProjectId !== "") {
            const filteredTasks = allTasks.filter(t => t.id_project == selectedProjectId);
            filteredTasks.forEach(t => {
                prasyaratDropdown.innerHTML += `<option value="${t.nama_task}">${t.nama_task} (${t.status_task})</option>`;
            });
        }
    });
</script>
@endsection
