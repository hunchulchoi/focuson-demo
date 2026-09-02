const GF_SUBJECT_DESC = {
    'math-aa': 'Paper 1부터 Paper 3까지 연결되는 사고력 훈련',
    'physics': '데이터 분석부터 신유형까지, 실전 대비',
    'biology': '흩어진 개념을 연결해 완성하는 전범위',
    'chemistry': '기출 패턴부터 신유형까지, 빈틈없는 대비'
  };
  const gfSubjects = FINAL_SUBJECT_KEYS.map(key => {
    const s = ibSubject(key);
    const course = findCourse(`op-final-${key}`);
    return { key, name: s.name, teacher: course ? course.teacher : '', desc: GF_SUBJECT_DESC[key] || '' };
  });

  /* ---------- Hero: 과목 씰 카드 자동 순환 ---------- */
  const GF_SUBJECT_POSTER = {
    'math-aa': 'https://focuson-toss-concept.vercel.app/assets/onepoint/grand-final-math-aa.png',
    'physics': 'https://focuson-toss-concept.vercel.app/assets/onepoint/grand-final-physics.png',
    'chemistry': 'https://focuson-toss-concept.vercel.app/assets/onepoint/grand-final-chemistry.png',
    'biology': 'https://focuson-toss-concept.vercel.app/assets/onepoint/grand-final-biology.png'
  };

  (function () {
    const cardsRoot = document.getElementById('gf-seal-cards');
    const dotsRoot = document.getElementById('gf-seal-dots');
    cardsRoot.innerHTML = gfSubjects.map((s, i) => {
      const poster = GF_SUBJECT_POSTER[s.key];
      if (poster) {
        return `<div class="gf-seal-card is-poster${i === 0 ? ' active' : ''}"><img src="${poster}" alt="IB Grand Final: ${s.name} 포스터" loading="lazy"></div>`;
      }
      return `
      <div class="gf-seal-card${i === 0 ? ' active' : ''}">
        <span class="gf-seal-badge en">0${i + 1}</span>
        <span class="gf-seal-vlabel">GRAND FINAL</span>
        <div class="gf-seal en">GF</div>
        <div class="gf-seal-name">${s.name}</div>
        <div class="gf-seal-code en">${s.key.replace('-', ' ').toUpperCase()} / HL</div>
      </div>`;
    }).join('');
    dotsRoot.innerHTML = gfSubjects.map((s, i) => `<button type="button" class="gf-seal-dot${i === 0 ? ' active' : ''}" aria-label="${s.name}"></button>`).join('');

    const cards = [...cardsRoot.children];
    const dots = [...dotsRoot.children];
    let idx = 0, timer;
    function go(n) {
      idx = (n + cards.length) % cards.length;
      cards.forEach((c, i) => c.classList.toggle('active', i === idx));
      dots.forEach((d, i) => d.classList.toggle('active', i === idx));
    }
    dots.forEach((d, i) => d.addEventListener('click', () => { go(i); reset(); }));
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function reset() { clearInterval(timer); if (!reduce) timer = setInterval(() => go(idx + 1), 3200); }
    reset();
    cardsRoot.addEventListener('mouseenter', () => clearInterval(timer));
    cardsRoot.addEventListener('mouseleave', reset);
  })();

  /* ---------- Courses: 과목별로 바로 상품(/course-detail/)으로 연결 ---------- */
  document.getElementById('gf-course-grid').innerHTML = gfSubjects.map(s => {
    const course = findCourse(`op-final-${s.key}`);
    const teacherPhoto = `https://focuson-toss-concept.vercel.app/assets/teachers/${s.teacher.replace(/\s*T$/, '')}.png`;
    return `
    <a class="gf-course-card" href="/course-detail/?course=op-final-${s.key}">
      <div class="gf-course-photo"><img src="${teacherPhoto}" alt="${s.teacher}: ${s.name}" loading="lazy"></div>
      <div class="gf-course-body">
        <span class="gf-course-eyebrow en">IB ${s.key.replace('-', ' ').toUpperCase()} / HL</span>
        <h3>${course.title}</h3>
        <p class="gf-course-teacher">${s.teacher}</p>
        <p class="gf-course-desc">${s.desc}</p>
      </div>
    </a>`;
  }).join('');

  /* ---------- Hit compare ---------- */
  (function () {
    const tabsRoot = document.getElementById('gf-hit-tabs');
    const cardsRoot = document.getElementById('gf-hit-cards');
    const note = document.getElementById('gf-hit-note');
    tabsRoot.innerHTML = gfSubjects.map((s, i) => `<span class="filter-pill${i === 0 ? ' active' : ''}" data-i="${i}">${s.name} <span class="en" style="opacity:.6;">HL</span></span>`).join('');
    cardsRoot.innerHTML = `
      <div class="gf-hit-card ours">
        <div class="gf-hit-cap"><span class="t">FOCUS ON 자체제작</span><span class="pill en">OURS</span></div>
        <div class="gf-hit-img" data-ours></div>
      </div>
      <div class="gf-hit-vs en">VS</div>
      <div class="gf-hit-card real">
        <div class="gf-hit-cap"><span class="t">실제 Final 기출</span><span class="pill en">HIT</span></div>
        <div class="gf-hit-img" data-real></div>
      </div>`;
    const oursImg = cardsRoot.querySelector('[data-ours]');
    const realImg = cardsRoot.querySelector('[data-real]');
    function render(i) {
      const s = gfSubjects[i];
      oursImg.textContent = `${s.name} 자체제작 문제 / 추후 제공`;
      realImg.textContent = `${s.name} 실제 기출 / 추후 제공`;
      note.innerHTML = `<b class="tbd">{{TBD: ${s.name} HL 적중 사례 확정 전}}</b>: 실제 적중 회차/문항 정보가 확정되면 업데이트됩니다.`;
    }
    render(0);
    [...tabsRoot.children].forEach((btn, i) => btn.addEventListener('click', () => {
      [...tabsRoot.children].forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      render(i);
    }));
  })();
