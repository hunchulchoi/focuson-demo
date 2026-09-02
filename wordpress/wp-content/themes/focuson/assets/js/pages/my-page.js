var MY_COURSES = [
    { id: 'ib-physics-hl', progress: 68, expires: '2026년 12월 31일' },
    { id: 'ib-math-aa-hl-t1', progress: 42, expires: '2026년 12월 31일' },
    { id: 'ib-math-ai-hl', progress: 15, expires: '2026년 10월 31일' },
    { id: 'op-paper3-math-aa', progress: 100, expires: '2026년 9월 5일' }
  ];

  document.getElementById('mp-course-count').textContent = MY_COURSES.length;

  document.getElementById('mp-course-list').innerHTML = MY_COURSES.map(function (m) {
    var c = findCourse(m.id);
    if (!c) return '';
    var thumbImg = c.thumb || (typeof ONEPOINT_THUMBS !== 'undefined' ? (ONEPOINT_THUMBS[c.program] || {})[c.subjectKey] : null);
    var thumbHTML = thumbImg ? '<img src="' + thumbImg + '" alt="' + c.title + '" loading="lazy">' : '';
    var pctLabel = m.progress >= 100 ? '수강완료' : m.progress + '% 학습';
    return (
      '<div class="mp-course-item">' +
        '<div class="thumb">' + thumbHTML + '</div>' +
        '<div class="info">' +
          '<h4>' + c.title + '</h4>' +
          '<div class="sub">수강기간 ' + m.expires + '까지</div>' +
          '<div class="mp-progress-row">' +
            '<div class="mp-progress-track"><div class="mp-progress-fill" style="width:' + m.progress + '%;"></div></div>' +
            '<span class="pct">' + pctLabel + '</span>' +
          '</div>' +
        '</div>' +
        '<a class="btn btn-secondary btn-sm go" href="/course-detail/?course=' + c.id + '">이어보기</a>' +
      '</div>'
    );
  }).join('');

  document.querySelectorAll('[data-toast]').forEach(function (btn) {
    btn.addEventListener('click', function () { showToast(btn.dataset.toast); });
  });

  initAriaTabGroup('.mp-tab[role="tab"]');

  document.getElementById('mp-pm-save').addEventListener('click', function () {
    var selected = document.querySelector('input[name="pm"]:checked');
    if (!selected) return;
    document.getElementById('mp-sub-card-label').textContent = selected.value;
    document.getElementById('modal-payment-method').classList.remove('open');
    showToast('결제수단이 ' + selected.value + '(으)로 변경되었습니다.');
  });

  document.getElementById('mp-cancel-confirm').addEventListener('click', function () {
    document.getElementById('modal-cancel-sub').classList.remove('open');
    document.getElementById('mp-sub-meta').innerHTML =
      '<span style="color:var(--color-blue);font-weight:600;">해지 예정</span>, 2026년 9월 15일까지 이용 가능, 이후 자동결제 없음<br>' +
      '결제수단 <strong id="mp-sub-card-label">' + document.getElementById('mp-sub-card-label').textContent + '</strong>';
    var cancelBtn = document.getElementById('mp-cancel-btn');
    cancelBtn.textContent = '해지 취소';
    cancelBtn.dataset.modalOpen = '';
    cancelBtn.removeAttribute('data-modal-open');
    cancelBtn.addEventListener('click', function () {
      showToast('구독 해지가 취소되었습니다. 정기결제가 계속 유지됩니다.');
    }, { once: true });
    showToast('구독이 해지 예정으로 변경되었습니다.');
  });

  document.getElementById('mp-info-save').addEventListener('click', function () {
    showToast('회원정보가 저장되었습니다.');
  });

  document.getElementById('mp-pw-save').addEventListener('click', function () {
    var current = document.getElementById('mp-pw-current');
    var next = document.getElementById('mp-pw-new');
    var confirm = document.getElementById('mp-pw-confirm');
    if (!current.value || !next.value) { showToast('현재 비밀번호와 새 비밀번호를 입력해주세요.'); return; }
    if (next.value.length < 8) { showToast('새 비밀번호는 8자 이상이어야 합니다.'); return; }
    if (next.value !== confirm.value) { showToast('새 비밀번호가 서로 일치하지 않습니다.'); return; }
    current.value = next.value = confirm.value = '';
    showToast('비밀번호가 변경되었습니다.');
  });

  document.getElementById('mp-logout-btn').addEventListener('click', function () {
    showToast('로그아웃되었습니다.');
    setTimeout(function () { location.href = '/'; }, 900);
  });

  document.getElementById('mp-delete-confirm').addEventListener('click', function () {
    document.getElementById('modal-delete-account').classList.remove('open');
    showToast('회원 탈퇴가 완료되었습니다.');
    setTimeout(function () { location.href = '/'; }, 900);
  });
