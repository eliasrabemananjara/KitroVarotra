document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('[data-admin-sidebar]');
  const backdrop = document.querySelector('[data-admin-backdrop]');
  const openBtn = document.querySelector('[data-admin-menu-toggle]');
  const closeBtn = document.querySelector('[data-admin-sidebar-close]');

  if (!sidebar || !backdrop) return;

  const setOpen = (open) => {
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    if (openBtn) {
      openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
  };

  if (openBtn) {
    openBtn.addEventListener('click', () => setOpen(true));
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', () => setOpen(false));
  }
  backdrop.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      setOpen(false);
    }
  });
});
