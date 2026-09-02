document.addEventListener('DOMContentLoaded', () => {
  try {
    const cart = JSON.parse(localStorage.getItem('focus-cart')) || [];
    document.querySelectorAll('#cart-count').forEach((el) => { el.textContent = String(cart.length); });
  } catch (e) { /* ignore malformed cart */ }

  const mobileNav = document.getElementById('mobile-nav');
  const openBtn = document.getElementById('mobile-menu-open');
  const closeBtn = document.getElementById('mobile-menu-close');
  const backdrop = document.getElementById('mobile-nav-backdrop');
  const closeMobile = () => { if (mobileNav) mobileNav.classList.remove('open'); };
  if (openBtn && mobileNav) openBtn.addEventListener('click', () => mobileNav.classList.add('open'));
  if (closeBtn) closeBtn.addEventListener('click', closeMobile);
  if (backdrop) backdrop.addEventListener('click', closeMobile);
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMobile(); });

  document.querySelectorAll('.mobile-group-title').forEach((title) => {
    title.addEventListener('click', () => {
      if (title.tagName === 'A') return;
      title.parentElement.classList.toggle('open');
    });
  });

  const mainNav = document.getElementById('main-nav');
  const megaMenuFull = document.getElementById('mega-menu-full');
  if (mainNav && megaMenuFull) {
    let megaCloseTimer;
    const HOVER_COOLDOWN = 1000;
    const HOVER_UNTIL_KEY = 'focuson-mega-hover-until';
    let hoverUntil = 0;
    try { hoverUntil = Number(sessionStorage.getItem(HOVER_UNTIL_KEY) || 0); } catch (e) { /* ignore */ }

    const hoverAllowed = () => Date.now() >= hoverUntil;
    const openMega = () => {
      if (!hoverAllowed()) return;
      clearTimeout(megaCloseTimer);
      megaMenuFull.classList.add('open');
    };
    const closeMega = () => {
      clearTimeout(megaCloseTimer);
      megaMenuFull.classList.remove('open');
    };
    const scheduleMegaClose = () => {
      clearTimeout(megaCloseTimer);
      megaCloseTimer = setTimeout(closeMega, 150);
    };
    const suppressHover = () => {
      closeMega();
      hoverUntil = Date.now() + HOVER_COOLDOWN;
      try { sessionStorage.setItem(HOVER_UNTIL_KEY, String(hoverUntil)); } catch (e) { /* ignore */ }
    };

    mainNav.addEventListener('mouseenter', openMega);
    mainNav.addEventListener('mouseleave', scheduleMegaClose);
    megaMenuFull.addEventListener('mouseenter', openMega);
    megaMenuFull.addEventListener('mouseleave', scheduleMegaClose);
    document.addEventListener('mousemove', (event) => {
      if (!hoverAllowed()) return;
      if (mainNav.contains(event.target) || megaMenuFull.contains(event.target)) openMega();
    }, { passive: true });
    const onHeaderMenuClick = (event) => {
      if (!event.target.closest('a')) return;
      suppressHover();
    };
    mainNav.addEventListener('click', onHeaderMenuClick);
    megaMenuFull.addEventListener('click', onHeaderMenuClick);
  }

  document.querySelectorAll('.accordion-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      trigger.closest('.accordion-item').classList.toggle('open');
    });
  });

  const tabs = [...document.querySelectorAll('.exp-tab[role="tab"]')];
  if (tabs.length) {
    const select = (tab) => tabs.forEach((item) => {
      const on = item === tab;
      item.setAttribute('aria-selected', on ? 'true' : 'false');
      item.tabIndex = on ? 0 : -1;
      const panel = document.getElementById(item.getAttribute('aria-controls'));
      if (panel) panel.hidden = !on;
    });
    tabs.forEach((tab, index) => {
      tab.tabIndex = tab.getAttribute('aria-selected') === 'true' ? 0 : -1;
      tab.addEventListener('click', () => select(tab));
      tab.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        const next = tabs[(index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
        next.focus();
        select(next);
      });
    });
  }

  const rmTabs = document.querySelectorAll('#rm-tabs .rm-step');
  const rmPanels = document.querySelectorAll('.rpanel');
  const rmLineFill = document.getElementById('rm-line-fill');
  const selectRmStep = (tab) => {
    const index = Number(tab.dataset.i);
    rmTabs.forEach((item) => { item.classList.remove('on'); item.setAttribute('aria-selected', 'false'); });
    rmPanels.forEach((panel) => panel.classList.remove('on'));
    tab.classList.add('on');
    tab.setAttribute('aria-selected', 'true');
    const panel = document.querySelector('.rpanel[data-i="' + index + '"]');
    if (panel) panel.classList.add('on');
    if (rmLineFill && rmTabs.length > 1) rmLineFill.style.width = (index / (rmTabs.length - 1)) * 100 + '%';
  };
  rmTabs.forEach((tab) => tab.addEventListener('click', () => selectRmStep(tab)));

  const grid = document.getElementById('rmx-grid');
  if (grid) {
    const colHeads = grid.querySelectorAll('.rmx-col-head');
    const cells = grid.querySelectorAll('.rmx-cell');
    colHeads.forEach((head) => {
      head.addEventListener('click', () => {
        const period = head.dataset.period;
        const already = head.getAttribute('aria-pressed') === 'true';
        colHeads.forEach((item) => item.setAttribute('aria-pressed', 'false'));
        if (already) {
          cells.forEach((cell) => cell.classList.remove('is-dim'));
          return;
        }
        head.setAttribute('aria-pressed', 'true');
        cells.forEach((cell) => {
          const periods = (cell.dataset.periods || '').split(',');
          cell.classList.toggle('is-dim', !periods.includes(period));
        });
      });
    });
  }

  const demoFill = document.querySelector('.demo-fill-login');
  if (demoFill) {
    demoFill.addEventListener('click', () => {
      const username = document.querySelector('#user_login');
      const password = document.querySelector('#user_pass');
      if (username && password) {
        username.value = demoFill.dataset.username;
        password.value = demoFill.dataset.password;
        username.dispatchEvent(new Event('input', { bubbles: true }));
        password.dispatchEvent(new Event('input', { bubbles: true }));
        password.focus();
        demoFill.classList.add('is-filled');
        const label = demoFill.querySelector('b');
        if (label) label.textContent = '입력 완료';
      }
    });
  }
});
