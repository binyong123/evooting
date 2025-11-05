// evooting/assets/js/app.js
document.addEventListener('click', e => {
  const t = e.target;
  if (t.matches('[data-confirm]')) {
    if (!confirm(t.getAttribute('data-confirm'))) {
      e.preventDefault();
    }
  }
});
