/**
 * Rise O Solution — Admin CMS Vanilla JavaScript
 */
document.addEventListener('DOMContentLoaded', function () {
  // Auto-dismiss alerts after 5 seconds if not persistent
  document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 300ms ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 300);
    }, 5000);
  });

  // Alert manual dismiss
  document.querySelectorAll('[data-alert-dismiss]').forEach(function (button) {
    button.addEventListener('click', function () {
      const alert = button.closest('.alert');
      if (alert) alert.remove();
    });
  });

  // Confirmation on destructive actions
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      const message = el.getAttribute('data-confirm') || 'Are you sure you want to proceed?';
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });
});

