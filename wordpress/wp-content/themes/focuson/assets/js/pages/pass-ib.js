const urlParams = new URLSearchParams(location.search);
  const state = { subject: urlParams.get('subject') || 'all', level: 'all' };

  function render() {
    const levelFilterEl = document.getElementById('level-filters');
    if (state.subject === 'focus-pass') {
      levelFilterEl.style.display = 'none';
      document.getElementById('course-grid').innerHTML = focusPassCardHTML('IB');
      return;
    }
    levelFilterEl.style.display = '';
    const filtered = PASS_COURSES.filter(c =>
      c.track === 'IB' &&
      (state.subject === 'all' || c.subjectKey === state.subject) &&
      (state.level === 'all' || c.level === state.level)
    );
    const cardsHTML = filtered.length
      ? filtered.map(courseCardHTML).join('')
      : '<p style="color:var(--color-text-muted);grid-column:1/-1;">조건에 맞는 강의가 없습니다.</p>';
    document.getElementById('course-grid').innerHTML = focusPassCardHTML('IB') + cardsHTML;
  }

  function buildPills(containerId, options, stateKey) {
    const el = document.getElementById(containerId);
    el.innerHTML = options.map(o => `<span class="filter-pill${o.value === state[stateKey] ? ' active' : ''}" data-value="${o.value}">${o.label}</span>`).join('');
    el.querySelectorAll('.filter-pill').forEach(pill => {
      pill.addEventListener('click', () => {
        el.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        state[stateKey] = pill.dataset.value;
        render();
      });
    });
  }

  buildPills('subject-filters', [{ value: 'all', label: '과목: 전체' }, { value: 'focus-pass', label: 'FOCUS PASS (전과목)' }].concat(IB_SUBJECTS.map(s => ({ value: s.key, label: s.name }))), 'subject');
  buildPills('level-filters', [{ value: 'all', label: '레벨: 전체' }, { value: 'HL', label: 'HL' }, { value: 'SL', label: 'SL' }], 'level');
  render();
