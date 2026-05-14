// =============================================
// Pet Health Record System — Main JS
// =============================================
document.addEventListener('DOMContentLoaded', function () {

  // ---- Confirm delete ----
  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', e => {
      const name = btn.dataset.name || 'this record';
      if (!confirm(`Are you sure you want to delete "${name}"? This cannot be undone.`)) {
        e.preventDefault();
      }
    });
  });

  // ---- Highlight overdue / due-soon next_due dates ----
  document.querySelectorAll('.next-due-date').forEach(el => {
    const raw = el.dataset.date;
    if (!raw) return;
    const due  = new Date(raw);
    const now  = new Date();
    now.setHours(0,0,0,0);
    const diff = Math.floor((due - now) / 86400000);
    if (diff < 0) {
      el.classList.add('overdue');
      el.title = `Overdue by ${Math.abs(diff)} day(s)`;
    } else if (diff <= 7) {
      el.classList.add('due-soon');
      el.title = `Due in ${diff} day(s)`;
    }
  });

  // ---- Auto-dismiss flash alerts after 5 seconds ----
  document.querySelectorAll('.alert-dismissible').forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      if (bsAlert) bsAlert.close();
    }, 5000);
  });

  // ---- Password toggle visibility ----
  document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.querySelector(btn.dataset.target);
      if (!input) return;
      const isText = input.type === 'text';
      input.type = isText ? 'password' : 'text';
      btn.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
  });

});
