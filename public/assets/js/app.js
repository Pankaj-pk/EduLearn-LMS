/* EduLearn LMS – Main JS */
document.addEventListener('DOMContentLoaded', function () {

  // ── Sidebar Toggle ──
  const menuToggle = document.getElementById('menuToggle');
  const sidebar    = document.getElementById('sidebar');
  const overlay    = document.getElementById('sidebarOverlay');
  if (menuToggle) {
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
    });
  }
  if (overlay) overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('show'); });

  // ── Notification Dropdown ──
  const notifBtn  = document.getElementById('notifBtn');
  const notifMenu = document.getElementById('notifDropdown');
  if (notifBtn && notifMenu) {
    notifBtn.addEventListener('click', e => { e.stopPropagation(); notifMenu.classList.toggle('show'); });
    document.addEventListener('click', () => notifMenu.classList.remove('show'));
  }

  // ── Auto-dismiss Alerts ──
  document.querySelectorAll('.alert-auto').forEach(el => {
    setTimeout(() => el.style.opacity = '0', 3500);
    setTimeout(() => el.remove(), 4000);
  });

  // ── Password Toggle ──
  document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', function () {
      const inp = document.querySelector(this.dataset.target);
      const ico = this.querySelector('i');
      if (!inp) return;
      if (inp.type === 'password') { inp.type = 'text'; ico.className = 'fas fa-eye-slash'; }
      else { inp.type = 'password'; ico.className = 'fas fa-eye'; }
    });
  });

  // ── Animate Progress Bars ──
  document.querySelectorAll('.progress-fill[data-width]').forEach(el => {
    const w = el.dataset.width;
    el.style.width = '0';
    setTimeout(() => { el.style.width = w + '%'; }, 200);
  });

  // ── File Preview ──
  document.querySelectorAll('.file-preview-input').forEach(inp => {
    inp.addEventListener('change', function () {
      const previewId = this.dataset.preview;
      const preview   = document.getElementById(previewId);
      if (!preview || !this.files[0]) return;
      const reader = new FileReader();
      reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
      reader.readAsDataURL(this.files[0]);
    });
  });

  // ── Confirm Delete ──
  document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
    btn.addEventListener('click', function (e) {
      const msg = this.dataset.msg || 'Are you sure you want to delete this?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

  // ── Role Tabs (Login) ──
  document.querySelectorAll('.role-tab').forEach(tab => {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      const roleInput = document.getElementById('roleInput');
      if (roleInput) roleInput.value = this.dataset.role;
    });
  });

  // ── Quiz Timer ──
  const timerEl = document.getElementById('quizTimer');
  if (timerEl) {
    let secs = parseInt(timerEl.dataset.seconds);
    const tick = setInterval(() => {
      secs--;
      const m = Math.floor(secs / 60), s = secs % 60;
      timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
      if (secs <= 60) timerEl.style.color = 'var(--danger)';
      if (secs <= 0) { clearInterval(tick); document.getElementById('quizForm')?.submit(); }
    }, 1000);
  }

  // ── Sticky Nav Background ──
  const pubNav = document.querySelector('.pub-nav');
  if (pubNav) {
    window.addEventListener('scroll', () => {
      pubNav.style.background = window.scrollY > 50
        ? 'rgba(15,23,42,1)' : 'rgba(15,23,42,0.96)';
    });
  }

  // ── Mark Lesson Complete (AJAX) ──
  const markBtn = document.getElementById('markCompleteBtn');
  if (markBtn) {
    markBtn.addEventListener('click', async function () {
      const lessonId  = this.dataset.lessonId;
      const courseId  = this.dataset.courseId;
      const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
      this.disabled = true;
      try {
        const res  = await fetch('/student/progress/toggle', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ lesson_id: lessonId, course_id: courseId }),
        });
        const data = await res.json();
        if (data.completed) {
          this.innerHTML = '<i class="fas fa-check-circle"></i> Completed';
          this.classList.replace('btn-outline-primary', 'btn-success');
        } else {
          this.innerHTML = '<i class="far fa-circle"></i> Mark Complete';
          this.classList.replace('btn-success', 'btn-outline-primary');
        }
        const progressBar  = document.querySelector('.course-progress-fill');
        const progressText = document.querySelector('.course-progress-text');
        if (progressBar)  progressBar.style.width = data.progress + '%';
        if (progressText) progressText.textContent = data.progress + '%';
        if (data.course_completed) showToast('🎉 Course completed! Certificate generated.', 'success');
      } catch (err) { showToast('Error updating progress.', 'danger'); }
      this.disabled = false;
    });
  }

  // ── Wishlist Toggle ──
  document.querySelectorAll('.wishlist-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
      const courseId  = this.dataset.courseId;
      const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
      try {
        const res  = await fetch('/student/wishlist/toggle', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ course_id: courseId }),
        });
        const data = await res.json();
        const ico  = this.querySelector('i');
        if (data.added) { ico.className = 'fas fa-heart'; ico.style.color = 'var(--danger)'; showToast('Added to wishlist', 'success'); }
        else            { ico.className = 'far fa-heart'; ico.style.color = ''; showToast('Removed from wishlist', 'info'); }
      } catch (err) { /* silent */ }
    });
  });

  // ── Toast ──
  window.showToast = function (msg, type = 'success') {
    const colors = { success: '#10B981', danger: '#EF4444', info: '#3B82F6', warning: '#F59E0B' };
    const icons  = { success: 'check-circle', danger: 'times-circle', info: 'info-circle', warning: 'exclamation-circle' };
    const t = document.createElement('div');
    t.style.cssText = `position:fixed;top:20px;right:20px;z-index:9999;background:#fff;padding:14px 18px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.15);display:flex;align-items:center;gap:10px;min-width:280px;max-width:400px;border-left:4px solid ${colors[type]};animation:slideInRight .3s ease`;
    t.innerHTML = `<i class="fas fa-${icons[type]}" style="color:${colors[type]};font-size:18px"></i><span style="font-size:14px;font-weight:500;color:#0F172A;flex:1">${msg}</span><button onclick="this.parentNode.remove()" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:16px">&times;</button>`;
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 300); }, 4000);
  };

  // Add CSS animation if missing
  if (!document.getElementById('toast-css')) {
    const s = document.createElement('style');
    s.id = 'toast-css';
    s.textContent = '@keyframes slideInRight{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}';
    document.head.appendChild(s);
  }
});
