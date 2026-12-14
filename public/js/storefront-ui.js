document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.querySelector('[data-eiser-navbar]');
  const toggle = document.querySelector('[data-eiser-mobile-toggle]');
  const drawer = document.querySelector('[data-eiser-mobile-drawer]');

  if (navbar) {
    const onScroll = () => {
      navbar.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  if (toggle && drawer) {
    toggle.addEventListener('click', () => {
      const isOpen = drawer.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }
});
