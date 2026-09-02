// 선택 목록(담기) 공통 렌더러 — 각 셀렉터가 자기 목록 배열과 렌더 함수를 갖고, 이 함수로 그려줌
  function renderSelectedList(listEl, cartCountEl, items, labelFn, onRemove) {
    cartCountEl.textContent = items.length;
    listEl.innerHTML = items.length
      ? items.map((item, i) => `
        <div class="ps-selected-item">
          <span>${labelFn(item)}</span>
          <button type="button" data-idx="${i}" aria-label="제거"><i class="ti ti-x" aria-hidden="true"></i></button>
        </div>`).join('')
      : '<p class="ps-selected-empty">아직 담은 과목이 없습니다.</p>';
    listEl.querySelectorAll('[data-idx]').forEach(btn => {
      btn.addEventListener('click', () => onRemove(Number(btn.dataset.idx)));
    });
  }

  // SINGLE PASS(IB DP / MYP·IGCSE) 공통 로직 — 과목·(레벨)·선생님을 골라 담기 → 여러 개를 한 번에 장바구니로
  function setupSinglePassPicker(cfg) {
    const subjectSelect = document.getElementById(cfg.subjectSelectId);
    const levelSelect = cfg.levelSelectId ? document.getElementById(cfg.levelSelectId) : null;
    const teacherSelect = document.getElementById(cfg.teacherSelectId);
    const nameEl = document.getElementById(cfg.nameId);
    const priceEl = document.getElementById(cfg.priceId);
    const listEl = document.getElementById(cfg.listId);
    const cartCountEl = document.getElementById(cfg.cartCountId);
    const modalEl = document.getElementById(cfg.modalId);
    let selected = [];

    subjectSelect.innerHTML = cfg.subjects.map(s => `<option value="${s.key}">${s.name}</option>`).join('');

    function currentSubject() {
      return cfg.subjects.find(s => s.key === subjectSelect.value);
    }
    function currentCourses() {
      const level = levelSelect ? levelSelect.value : undefined;
      return PASS_COURSES.filter(c => c.track === cfg.track && c.subjectKey === subjectSelect.value && (!levelSelect || c.level === level));
    }
    function refreshTeachers() {
      const courses = currentCourses();
      // Math AI처럼 coTeach인 과목은 PASS_COURSES에 선생님 세트가 이미 한 묶음으로 들어있어 옵션이 자동으로 하나만 뜸
      teacherSelect.innerHTML = courses.map(c => `<option value="${c.id}">${c.teacher}</option>`).join('');
      refreshPreview();
    }
    function refreshPreview() {
      const s = currentSubject();
      const course = findCourse(teacherSelect.value);
      if (!s || !course) return;
      nameEl.textContent = `${course.title} / ${course.teacher}`;
      priceEl.textContent = s.pricePerTerm + '만원';
    }
    subjectSelect.addEventListener('change', refreshTeachers);
    if (levelSelect) levelSelect.addEventListener('change', refreshTeachers);
    teacherSelect.addEventListener('change', refreshPreview);
    refreshTeachers();

    function render() {
      renderSelectedList(listEl, cartCountEl, selected, item => `${item.course.title} / ${item.course.teacher} / ${item.price}만원`, idx => {
        selected.splice(idx, 1);
        render();
      });
    }
    render();

    document.getElementById(cfg.addBtnId).addEventListener('click', () => {
      const s = currentSubject();
      const course = findCourse(teacherSelect.value);
      if (!s || !course) return;
      if (selected.some(item => item.course.id === course.id)) { showToast('이미 담은 과목입니다.'); return; }
      selected.push({ course, price: s.pricePerTerm });
      render();
    });

    document.getElementById(cfg.cartBtnId).addEventListener('click', () => {
      if (!selected.length) { showToast('먼저 과목을 담기 목록에 추가해주세요.'); return; }
      addToCart(selected.map(item => ({
        title: item.course.title,
        meta: `${item.course.track} / ${item.course.subject}${item.course.level ? ' ' + item.course.level : ''} / ${item.course.teacher} / ${item.price}만원/6개월`
      })));
      selected = [];
      render();
      modalEl.classList.remove('open');
    });
  }

  setupSinglePassPicker({
    modalId: 'single-ib', track: 'IB', subjects: IB_SUBJECTS,
    subjectSelectId: 'ib-subject-select', levelSelectId: 'ib-level-select', teacherSelectId: 'ib-teacher-select',
    nameId: 'ib-sel-name', priceId: 'ib-sel-price', addBtnId: 'ib-add-btn',
    listId: 'ib-selected-list', cartBtnId: 'ib-cart-btn', cartCountId: 'ib-cart-count'
  });

  setupSinglePassPicker({
    modalId: 'single-myp', track: 'MYP/IGCSE', subjects: MYP_SUBJECTS,
    subjectSelectId: 'myp-subject-select', levelSelectId: null, teacherSelectId: 'myp-teacher-select',
    nameId: 'myp-sel-name', priceId: 'myp-sel-price', addBtnId: 'myp-add-btn',
    listId: 'myp-selected-list', cartBtnId: 'myp-cart-btn', cartCountId: 'myp-cart-count'
  });

  // IB 특강 — 특강 선택 → 과목 선택(하위 목록 자동 갱신) → 담기 → 여러 개를 한 번에 장바구니로
  (function setupLecturePicker() {
    const programSelect = document.getElementById('lecture-program-select');
    const subjectSelect = document.getElementById('lecture-subject-select');
    const nameEl = document.getElementById('lecture-sel-name');
    const teacherEl = document.getElementById('lecture-sel-teacher');
    const descEl = document.getElementById('lecture-sel-desc');
    const listEl = document.getElementById('lecture-selected-list');
    const cartCountEl = document.getElementById('lecture-cart-count');
    const modalEl = document.getElementById('ib-lecture');
    let selected = [];

    programSelect.innerHTML = ONE_POINT_PROGRAMS.map(p => `<option value="${p.key}">${p.name}</option>`).join('');

    function currentCourse() {
      const p = ONE_POINT_PROGRAMS.find(x => x.key === programSelect.value);
      return findCourse(`op-${p.key}-${subjectSelect.value}`);
    }
    function fillSubjects() {
      const p = ONE_POINT_PROGRAMS.find(x => x.key === programSelect.value);
      subjectSelect.innerHTML = p.subjects.map(k => `<option value="${k}">${ibSubject(k).name}</option>`).join('');
      refreshPreview();
    }
    function refreshPreview() {
      const course = currentCourse();
      if (!course) return;
      const p = ONE_POINT_PROGRAMS.find(x => x.key === programSelect.value);
      nameEl.textContent = course.title;
      teacherEl.textContent = course.teacher;
      descEl.textContent = `${p.duration} / ${course.subject}`;
    }
    programSelect.addEventListener('change', fillSubjects);
    subjectSelect.addEventListener('change', refreshPreview);
    fillSubjects();

    function render() {
      renderSelectedList(listEl, cartCountEl, selected, course => `${course.programName} / ${course.title}`, idx => {
        selected.splice(idx, 1);
        render();
      });
    }
    render();

    document.getElementById('lecture-add-btn').addEventListener('click', () => {
      const course = currentCourse();
      if (!course) return;
      if (selected.some(c => c.id === course.id)) { showToast('이미 담은 특강입니다.'); return; }
      selected.push(course);
      render();
    });

    document.getElementById('lecture-cart-btn').addEventListener('click', () => {
      if (!selected.length) { showToast('먼저 특강을 담기 목록에 추가해주세요.'); return; }
      addToCart(selected.map(course => ({
        title: course.title,
        meta: `${course.programName} / ${course.subject}`
      })));
      selected = [];
      render();
      modalEl.classList.remove('open');
    });
  })();

  initAriaTabGroup('.price-tab[role="tab"]');
  // 카드의 수강신청하기 버튼은 data-modal-open으로 main.js의 initModal()이 팝업을 띄워줌
