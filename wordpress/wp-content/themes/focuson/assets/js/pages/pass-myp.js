const urlParams = new URLSearchParams(location.search);
  const state = { subject: urlParams.get('subject') || 'all' };

  function render() {
    if (state.subject === 'focus-pass') {
      document.getElementById('course-grid').innerHTML = focusPassCardHTML('MYP/IGCSE');
      return;
    }
    const filtered = PASS_COURSES.filter(c =>
      c.track === 'MYP/IGCSE' &&
      (state.subject === 'all' || c.subjectKey === state.subject)
    );
    const cardsHTML = filtered.length
      ? filtered.map(courseCardHTML).join('')
      : '<p style="color:var(--color-text-muted);grid-column:1/-1;">조건에 맞는 강의가 없습니다.</p>';
    document.getElementById('course-grid').innerHTML = focusPassCardHTML('MYP/IGCSE') + cardsHTML;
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

  buildPills('subject-filters', [{ value: 'all', label: '과목: 전체' }, { value: 'focus-pass', label: 'FOCUS PASS (전과목)' }].concat(MYP_SUBJECTS.map(s => ({ value: s.key, label: s.name }))), 'subject');
  render();
