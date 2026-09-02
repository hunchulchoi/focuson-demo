function rosterRowHTML(c) {
    return `
      <div class="fp-roster-row">
        <div class="subject">${c.title}${c.level ? '' : ''}</div>
        <div class="teacher">${c.teacher}</div>
      </div>`;
  }
  document.getElementById('fp-panel-ib').innerHTML = PASS_COURSES.filter(c => c.track === 'IB').map(rosterRowHTML).join('');
  document.getElementById('fp-panel-myp').innerHTML = PASS_COURSES.filter(c => c.track === 'MYP/IGCSE').map(rosterRowHTML).join('');

  initAriaTabGroup('.fp-list-tabs .filter-pill[role="tab"]');

  document.getElementById('fp-apply-btn').addEventListener('click', () => {
    addToCart([{ title: 'FOCUS PASS (IB DP)', meta: '전 과목 무제한, 월 399,000원' }]);
  });
