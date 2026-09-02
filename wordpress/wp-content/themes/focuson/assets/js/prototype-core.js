function showToast(message) {
  let toast = document.getElementById('focus-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'focus-toast';
    toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:var(--color-primary);color:#fff;padding:12px 20px;border-radius:8px;font-size:13.5px;z-index:400;box-shadow:0 8px 24px rgba(0,0,0,0.25);opacity:0;transition:opacity 0.2s ease;';
    document.body.appendChild(toast);
  }
  toast.textContent = message;
  requestAnimationFrame(() => { toast.style.opacity = '1'; });
  clearTimeout(toast._t);
  toast._t = setTimeout(() => { toast.style.opacity = '0'; }, 2400);
}

function initAccordions() {
  document.querySelectorAll('.accordion-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      trigger.closest('.accordion-item').classList.toggle('open');
    });
  });
}

function initTabs() {
  document.querySelectorAll('.tabs').forEach(tabBar => {
    const buttons = tabBar.querySelectorAll('.tab-btn');
    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const panelGroup = tabBar.parentElement.querySelectorAll('.tab-panel');
        panelGroup.forEach(p => p.classList.remove('active'));
        document.getElementById(btn.dataset.tab).classList.add('active');
      });
    });
  });
}

function initAriaTabGroup(selector) {
  const tabs = [...document.querySelectorAll(selector)];
  if (!tabs.length) return;
  const select = (tab) => tabs.forEach(t => {
    const on = t === tab;
    t.setAttribute('aria-selected', on ? 'true' : 'false');
    t.tabIndex = on ? 0 : -1;
    const panel = document.getElementById(t.getAttribute('aria-controls'));
    if (panel) panel.hidden = !on;
  });
  tabs.forEach((t, i) => {
    t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1;
    t.addEventListener('click', () => select(t));
    t.addEventListener('keydown', e => {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      e.preventDefault();
      const n = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
      n.focus();
      select(n);
    });
  });
}

function getCart() {
  try { return JSON.parse(localStorage.getItem('focus-cart')) || []; } catch (e) { return []; }
}

function saveCart(cart) {
  localStorage.setItem('focus-cart', JSON.stringify(cart));
  document.querySelectorAll('#cart-count').forEach(el => el.textContent = cart.length);
}

function addToCart(items, opts = {}) {
  const cart = getCart();
  items.forEach(item => cart.push(item));
  saveCart(cart);
  if (opts.redirect) {
    location.href = '/cart/';
    return;
  }
  showToast(items.length > 1 ? '강의와 교재를 장바구니에 담았습니다.' : '장바구니에 담았습니다.');
}

function removeFromCart(index) {
  const cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
}

function initModal() {
  document.querySelectorAll('[data-modal-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById(btn.dataset.modalOpen).classList.add('open');
    });
  });
  document.querySelectorAll('[data-modal-close]').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.modal-overlay').classList.remove('open');
    });
  });
}

function teacherAvatarHTML(teacherStr, cls) {
  const firstName = teacherStr.split(', ')[0].replace(/\s*(원장|선생님)$/, '').trim();
  return `<span class="${cls}"><img src="https://focuson-toss-concept.vercel.app/assets/teachers/${firstName}.png" alt="${firstName}" loading="lazy" onerror="this.parentElement.style.display='none'"></span>`;
}

const ONEPOINT_THUMBS = {
  '1st-pass': {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/수학.png',
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/물리.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/화학.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/생물.png'
  },
  'paper1b': {
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/physics p1b.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/chem p1b.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/bio p1b.png'
  },
  'paper3': {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/aa paper3.png'
  },
  'final': {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/aa final.png',
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/physics final.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/chem final.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/bio final.png'
  }
};

function courseCardHTML(c) {
  const tagLine = c.type === 'onepoint'
    ? `<span class="badge badge-sky">${c.programName}</span>`
    : '';
  const footTag = c.type === 'onepoint' ? '' : (c.price || c.tag);
  const metaLine = c.type === 'onepoint' ? c.teacher : `${teacherAvatarHTML(c.teacher, 't-avatar')}${c.teacher}${c.type === 'pass' ? '' : `, ${c.lessons}강`}`;
  const thumbImg = c.thumb || (ONEPOINT_THUMBS[c.program] || {})[c.subjectKey] || null;
  const thumbHTML = thumbImg ? `<img src="${thumbImg}" alt="${c.title}" loading="lazy">` : c.subject;
  return `
    <a class="card course-card" href="/course-detail/?course=${c.id}">
      <div class="thumb">${thumbHTML}</div>
      <div class="body">
        ${tagLine}
        <h3>${c.title}</h3>
        <div class="meta">${metaLine}</div>
        <div class="foot"><span class="price">${footTag || ''}</span></div>
      </div>
    </a>`;
}

function focusPassCardHTML(track) {
  const info = track === 'MYP/IGCSE'
    ? { desc: 'MYP/IGCSE 전 과목 무제한 수강권', price: '월 299,000원', thumb: 'https://focuson-toss-concept.vercel.app/assets/courses/focus-pass-myp.png' }
    : { desc: 'IB DP 전 과목 무제한 수강권', price: '월 399,000원', thumb: 'https://focuson-toss-concept.vercel.app/assets/courses/focus-pass-ib.png' };
  const thumbHTML = info.thumb ? `<img src="${info.thumb}" alt="FOCUS PASS" loading="lazy">` : 'FOCUS PASS';
  return `
    <a class="card course-card" href="/focus-pass/">
      <div class="thumb">${thumbHTML}</div>
      <div class="body">
        <span class="badge badge-sky" style="font-weight:700;">${info.desc}</span>
        <h3>FOCUS PASS</h3>
        <div class="foot"><span class="price">${info.price}</span></div>
      </div>
    </a>`;
}

document.addEventListener('DOMContentLoaded', () => {
  initAccordions();
  initTabs();
  initModal();
  saveCart(getCart());
});
