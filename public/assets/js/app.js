(() => {
  const yearEl = document.getElementById('vp-year');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  document.querySelectorAll('form[data-auto-submit="change"]').forEach((form) => {
    form.querySelectorAll('select').forEach((sel) => {
      sel.addEventListener('change', () => form.submit());
    });
  });
})();
