document.getElementById('signup-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var pw = document.getElementById('su-pw');
    var pwConfirm = document.getElementById('su-pw-confirm');
    if (pw.value.length < 8) { showToast('비밀번호는 8자 이상이어야 합니다.'); return; }
    if (pw.value !== pwConfirm.value) { showToast('비밀번호가 서로 일치하지 않습니다.'); return; }
    if (!document.querySelector('input[name="su-referral"]:checked')) { showToast('FOCUS ON을 알게 된 경로를 선택해주세요.'); return; }
    if (!document.querySelector('input[name="su-expectation"]:checked')) { showToast('기대하는 점을 선택해주세요.'); return; }
    if (!document.getElementById('su-agree').checked) { showToast('이용약관 및 개인정보처리방침에 동의해주세요.'); return; }

    document.getElementById('signup-form').style.display = 'none';
    document.getElementById('signup-success').classList.add('show');
  });
