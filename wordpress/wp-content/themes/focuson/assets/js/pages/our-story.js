// 손글씨 타이핑 애니메이션
  (function() {
    const el = document.getElementById('story-handwrite');
    const cursor = el?.nextElementSibling;
    if (!el) return;
    const text = 'FOCUS ON STORY';
    let i = 0;
    // 첫 글자 전 잠깐 멈춤 (폰트 로드 여유)
    setTimeout(function type() {
      el.textContent = text.slice(0, i + 1);
      i++;
      if (i < text.length) {
        // 속도에 약간의 리듬감 (공백 앞뒤는 조금 느리게)
        const delay = text[i] === ' ' ? 180 : 60 + Math.random() * 60;
        setTimeout(type, delay);
      } else {
        // 다 쓰면 커서 페이드아웃
        setTimeout(() => cursor?.classList.add('done'), 800);
      }
    }, 600);
  })();

  // 서명 타이핑 애니메이션 — 인사말 카드가 뷰포트에 들어오면 시작
  (function() {
    const sigs = [
      { el: document.getElementById('sig-1'), cur: document.getElementById('sig-cur-1'), text: '이동민' },
      { el: document.getElementById('sig-2'), cur: document.getElementById('sig-cur-2'), text: '조규연' },
      { el: document.getElementById('sig-3'), cur: document.getElementById('sig-cur-3'), text: '조유상' },
    ];
    if (!sigs[0].el) return;

    // 커서 처음엔 숨김
    sigs.forEach(s => s.cur.classList.add('hidden'));

    function typeOne(sig, onDone) {
      sig.cur.classList.remove('hidden');
      let i = 0;
      function tick() {
        sig.el.textContent = sig.text.slice(0, i + 1);
        i++;
        if (i < sig.text.length) {
          setTimeout(tick, 80 + Math.random() * 60);
        } else {
          setTimeout(() => { sig.cur.classList.add('hidden'); onDone && onDone(); }, 300);
        }
      }
      tick();
    }

    function startSigAnimation() {
      typeOne(sigs[0], () => {
        setTimeout(() => typeOne(sigs[1], () => {
          setTimeout(() => typeOne(sigs[2]), 200);
        }), 200);
      });
    }

    // IntersectionObserver로 카드가 뷰에 들어올 때 시작 (fallback: 2.5초 후 강제 실행)
    const letter = document.querySelector('.story-letter');
    let started = false;
    function tryStart() { if (!started) { started = true; startSigAnimation(); } }
    if (!letter) { tryStart(); return; }
    const obs = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) { obs.disconnect(); tryStart(); }
    }, { threshold: 0.3 });
    obs.observe(letter);
    setTimeout(tryStart, 2500);
  })();

  // 콘텐츠 배경 마퀴 — 4장 이미지 두 벌을 무한 반복
  const CONTENT_IMGS = [
    'https://focuson-toss-concept.vercel.app/assets/content-020.png',
    'https://focuson-toss-concept.vercel.app/assets/content-021.png',
    'https://focuson-toss-concept.vercel.app/assets/content-022.png',
    'https://focuson-toss-concept.vercel.app/assets/content-023.png'
  ];
  const bg = document.getElementById('content-bg');
  if (bg) {
    const track = document.createElement('div');
    track.className = 'story-content-track';
    // 두 벌 복제해서 끊김 없이 루프
    [...CONTENT_IMGS, ...CONTENT_IMGS].forEach(src => {
      const img = document.createElement('img');
      img.src = src;
      img.alt = '';
      img.loading = 'lazy';
      track.appendChild(img);
    });
    bg.appendChild(track);

    // 트랙 높이를 텍스트 오버레이 높이에 맞춤
    const overlay = bg.nextElementSibling;
    const sync = () => { bg.style.height = overlay.offsetHeight + 'px'; };
    sync();
    window.addEventListener('resize', sync);
  }

  const REVIEWER_DETAILS = {
    1: {
      title: '[검수총괄] MIA KWON (2019 IB 만점자)',
      quote: '탄탄한 커리큘럼과 실전 적용으로 학습 효율 극대화',
      body: 'IB에서 고득점을 목표로 하는 학생에게 수학은 과정 시작 전에 확실히 다지고 가야 할 중요한 과목입니다.\n\nFocusON의 수학 강의는 체계적인 커리큘럼을 바탕으로 기본을 확실히 다질 수 있도록 검토했으며, 심화 과정까지 단계적으로 이해할 수 있도록 구성했습니다.\n\n다양한 응용 예제를 통해 수학적 사고력을 키울 수 있도록 도와주며, 시험 대비 전략도 체계적으로 제공했습니다.\n\n개념 이해에 어려움을 겪는 학생들을 위해 맞춤형 설명과 반복 학습 기회를 충분히 제공하여 학습의 깊이를 더할 수 있게 했습니다.\n\n이 강의는 학생들이 자신감을 가지고 IB Final에 임할 수 있도록, 수학 실력을 탄탄하게 다질 최적의 선택입니다.'
    },
    2: {
      title: '[시스템검수] ALICE KIM (2023 IB 만점자)',
      quote: '학생별 관리 리포트와 최신 IB 콘텐츠로 만점을 향한 완벽한 방향 제시',
      body: 'IB 과정은 과목과 내용이 방대해 학생 혼자서는 학습 방향을 잡기 어렵습니다.\n\n이러한 학생들을 위해, FOCUS ON은 철저한 관리 패키지를 준비했습니다.\n\n학생 개개인의 학습 상황에 대한 리포트와 꼼꼼한 피드백을 통해 부족한 부분을 빠르게 파악하고 보완할 수 있도록 설계했습니다.\n\n또한 ZOOM 그룹클래스, 1:1 Q&A 등의 시스템으로 각 IB 과목을 균형 있게 공부할 수 있도록 했습니다.\n\n특히 FOCUS ON의 1:1 Q&A 시스템은 기존의 온라인 강의와 차별화된 핵심 요소입니다.\n\n모르는 문제나 이해가 안 되는 개념이 생겼을 때, 빠르고 정확한 답변을 받을 수 있어 학습 효율을 극대화합니다.\n\nFOCUS ON의 시스템은 단순한 인강을 넘어, 학생들이 IB 시험에서 최고의 성과를 낼 수 있도록 최적화된 환경을 제공합니다.'
    },
    3: {
      title: '[콘텐츠검수] MICHELLE GU (2023 IB 44점)',
      quote: '복잡한 개념도 쉽게, 체계적인 콘텐츠 설계로 IB 자신감 UP',
      body: 'IB를 공부하면서 개념은 이해했지만 문제 풀이에서 그 개념을 어떻게 적용해야 할지 어려움을 느끼는 경우가 많습니다.\n\nFOCUS ON 강의에서는 각 subunit의 개념 설명이 끝날 때마다 IB 스타일의 연습 문제를 함께 풀며, 문제 접근 방식과 풀이 방법을 자연스럽게 익힐 수 있도록 구성했습니다.\n\n이를 통해 학생들이 조금 더 복잡하거나 응용된 문제에 대한 두려움을 줄이고, 보다 자신 있게 접근할 수 있도록 검토했습니다.\n\n특히 주관식 문제에서는 어떻게 답을 작성해야 포인트를 얻는지에 대한 명확한 지침을 제공하여, markscheme을 암기하지 않고도 답안 작성 요령을 확실히 이해할 수 있도록 도왔습니다.\n\n또한, 각 subunit마다 정리된 Summary 페이지는 중요한 내용들이 보기 쉽게 구성되어 있어, 학생들이 학습 이해도를 스스로 체크하기에 매우 유용하도록 설계했습니다.'
    },
    4: {
      title: '[콘텐츠검수] HAZEL LIM (IGCSE 10A* / A-LEVEL 5A* / AS-LEVEL PHYSICS TOP IN VIETNAM)',
      quote: '시험 범위에 딱 맞춘, IGCSE/MYP 대비의 최적의 선택',
      body: 'FOCUS ON이 제공하는 IGCSE/MYP 전문 콘텐츠의 가장 큰 강점은 학생들이 시험 범위와 일치하지 않는 자료들로 인해 혼란을 겪는 문제를 해결할 수 있도록 철저히 설계되었다는 점입니다.\n\n기존의 여러 자료들이 유용하더라도 시험 범위와 100% 일치하지 않아 past paper를 풀 때 혼동을 겪는 학생들이 많았는데, 이러한 문제를 철저히 분석해 콘텐츠를 제작했습니다.\n\n이 콘텐츠는 시험 범위와 과거 기출문제들을 면밀히 검토한 결과물로, 학생들이 불필요한 자료를 따로 찾을 필요 없이 한 번에 모든 학습을 끝낼 수 있도록 구성되었습니다.\n\n더불어, FOCUS ON은 각 과목별 핵심 개념을 심도 있게 다루면서도 학생들이 자주 놓치는 부분을 보완할 수 있도록 세심하게 구성했습니다.\n\n이와 같은 체계적인 콘텐츠는 학생들이 시험에서 최고의 성과를 낼 수 있도록 철저히 검수된 완벽한 리소스입니다.'
    }
  };
  const reviewerOverlay = document.getElementById('reviewer-modal-overlay');
  const reviewerBody = document.getElementById('reviewer-modal-body');
  document.querySelectorAll('.reviewer-more').forEach(btn => {
    btn.addEventListener('click', () => {
      const data = REVIEWER_DETAILS[btn.dataset.target];
      reviewerBody.innerHTML = `<h3>${data.title}</h3><p class="modal-quote">"${data.quote}"</p><div class="modal-body-text">${data.body}</div>`;
      reviewerOverlay.classList.add('open');
    });
  });
  document.querySelector('.reviewer-modal-close').addEventListener('click', () => reviewerOverlay.classList.remove('open'));
  reviewerOverlay.addEventListener('click', e => { if (e.target === reviewerOverlay) reviewerOverlay.classList.remove('open'); });
