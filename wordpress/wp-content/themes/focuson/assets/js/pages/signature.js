/* ---------- 실제 3D 렌더 목업 (디자이너 제작 PNG) ---------- */
  const SIGNATURE_3D = {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/MATH 3D.png',
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/PHYSICS 3D.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/CHEM 3D.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/BIO 3D.png'
  };
  const HUAHWA_3D = {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/math 체화.png',
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/physics 체화.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/chem 체화.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/bio 체화.png'
  };
  const TEACHER_PHOTO = {};
  FIRST_PASS_SUBJECT_KEYS.forEach(key => {
    TEACHER_PHOTO[key] = `https://focuson-toss-concept.vercel.app/assets/teachers/${FIRST_PASS_TEACHERS[key].replace(/\s*(원장|선생님)$/, '')}.png`;
  });

  /* ---------- Gallery: Signature / 체화 슬라이드쇼 ---------- */
  function buildSlider(trackId, thumbMap, labelPrefix) {
    document.getElementById(trackId).innerHTML = FIRST_PASS_SUBJECT_KEYS.map(key => {
      const s = ibSubject(key);
      return `<div class="sig-slide" data-caption="IB ${s.name}"><img src="${thumbMap[key]}" alt="${labelPrefix}: IB ${s.name}"></div>`;
    }).join('');
  }
  buildSlider('sig-track-signature', SIGNATURE_3D, 'Signature 교재');
  buildSlider('sig-track-huahwa', HUAHWA_3D, '체화 교재');

  function initSigSlider(root) {
    const track = root.querySelector('.sig-slider-track');
    const viewport = root.querySelector('.sig-slider-viewport');
    const slides = Array.from(track.children);
    const dotsWrap = root.querySelector('.sig-dots');
    const caption = root.querySelector('.sig-slide-caption');
    let idx = 0;

    dotsWrap.innerHTML = slides.map((_, i) => `<button type="button" class="sig-dot${i === 0 ? ' active' : ''}" data-i="${i}" aria-label="${i + 1}번째 과목 보기"></button>`).join('');
    const dots = Array.from(dotsWrap.children);

    function go(i) {
      idx = (i + slides.length) % slides.length;
      track.style.transform = `translateX(-${idx * 100}%)`;
      dots.forEach((d, di) => d.classList.toggle('active', di === idx));
      caption.textContent = slides[idx].dataset.caption || '';
    }

    root.querySelector('.prev').addEventListener('click', () => go(idx - 1));
    root.querySelector('.next').addEventListener('click', () => go(idx + 1));
    dots.forEach(d => d.addEventListener('click', () => go(+d.dataset.i)));

    /* 터치/드래그로 옆으로 스와이프 */
    let dragging = false, startX = 0, currentX = 0, vpWidth = 0;

    function dragStart(x) {
      dragging = true;
      startX = currentX = x;
      vpWidth = viewport.getBoundingClientRect().width;
      track.style.transition = 'none';
    }
    function dragMove(x) {
      if (!dragging) return;
      currentX = x;
      const percent = ((currentX - startX) / vpWidth) * 100;
      track.style.transform = `translateX(calc(-${idx * 100}% + ${percent}%))`;
    }
    function dragEnd() {
      if (!dragging) return;
      dragging = false;
      track.style.transition = '';
      const dx = currentX - startX;
      if (Math.abs(dx) > 40) go(idx + (dx < 0 ? 1 : -1));
      else go(idx);
    }

    viewport.addEventListener('touchstart', e => dragStart(e.touches[0].clientX), { passive: true });
    viewport.addEventListener('touchmove', e => dragMove(e.touches[0].clientX), { passive: true });
    viewport.addEventListener('touchend', dragEnd);

    viewport.addEventListener('mousedown', e => { e.preventDefault(); dragStart(e.clientX); });
    window.addEventListener('mousemove', e => dragMove(e.clientX));
    window.addEventListener('mouseup', dragEnd);

    go(0);
  }

  document.querySelectorAll('.sig-slider').forEach(initSigSlider);

  /* ---------- Courses: 시즌 탭 + 포스터 카드 ---------- */
  const SIG_SEASONS = [
    { key: 'full', label: 'IB DP 2년 전범위 1회독', badge: '시즌 1+2 (DP1+2)' },
    { key: 'dp1', label: 'DP1 전범위 1회독', badge: '시즌 1 (DP1)' },
    { key: 'dp2', label: 'DP2 전범위 1회독', badge: '시즌 2 (DP2)' }
  ];
  let sigSeason = 'full';

  /* 수학은 과목당, 과학(물리/화학/생물)은 공통 가격. 시즌1+시즌2를 함께 들으면 10% 할인. */
  const SIG_PRICING = {
    'math-aa': { season: 120, full: 216 },
    'physics': { season: 110, full: 198 },
    'chemistry': { season: 110, full: 198 },
    'biology': { season: 110, full: 198 }
  };

  function priceBlockHTML(key) {
    const p = SIG_PRICING[key];
    const badge = SIG_SEASONS.find(o => o.key === sigSeason).badge;
    const badgeHTML = `<span class="sig-season-badge">${badge}</span>`;
    if (sigSeason === 'full') {
      const was = p.season * 2;
      return `<div class="sig-price">${badgeHTML}<span class="was">${was}만원</span><span class="now">${p.full}만원</span><span class="dc">10% 할인</span></div>`;
    }
    return `<div class="sig-price">${badgeHTML}<span class="now">${p.season}만원</span></div>`;
  }

  function renderSeasonTabs() {
    document.getElementById('sig-season-tabs').innerHTML = SIG_SEASONS.map(o =>
      `<span class="filter-pill${o.key === sigSeason ? ' active' : ''}" data-key="${o.key}">${o.label}</span>`
    ).join('');
    document.querySelectorAll('#sig-season-tabs .filter-pill').forEach(pill => {
      pill.addEventListener('click', () => {
        sigSeason = pill.dataset.key;
        renderSeasonTabs();
        renderCourseGrid();
      });
    });
  }

  function renderCourseGrid() {
    document.getElementById('sig-course-grid').innerHTML = FIRST_PASS_SUBJECT_KEYS.map(key => {
      const s = ibSubject(key);
      const title = FIRST_PASS_TITLES[key];
      const teacher = FIRST_PASS_TEACHERS[key];
      const courseId = `op-1st-pass-${key}`;
      return `
        <a class="sig-poster" href="/course-detail/?course=${courseId}">
          <div class="sig-poster-eyebrow">IB ${s.name.toUpperCase()} HL</div>
          <div class="sig-poster-title">${title}</div>
          <div class="sig-poster-teacher">${teacher}</div>

          <div class="sig-cover-row">
            <div class="cover"><img src="${SIGNATURE_3D[key]}" alt="Signature 교재: ${s.name}" loading="lazy"></div>
            <div class="cover cover-huahwa"><img src="${HUAHWA_3D[key]}" alt="체화 교재: ${s.name}" loading="lazy"></div>
            <div class="cover"><img src="${TEACHER_PHOTO[key]}" alt="${teacher}: ${s.name}" loading="lazy"></div>
          </div>
          <div class="sig-cover-caps"><span>Signature</span><span>체화</span><span>${teacher}</span></div>

          ${priceBlockHTML(key)}
        </a>`;
    }).join('');
  }

  renderSeasonTabs();
  renderCourseGrid();
