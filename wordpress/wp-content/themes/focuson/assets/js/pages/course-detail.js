const params = new URLSearchParams(location.search);
  const course = findCourse(params.get('course')) || findCourse('ib-physics-hl');

  document.title = `${course.title}: FOCUS ON`;

  const listHref = course.type === 'pass'
    ? (course.track === 'IB' ? '/pass-ib/' : course.track === 'MYP/IGCSE' ? '/pass-myp/' : '/pass-ap/')
    : '/one-point/';
  const listLabel = course.type === 'pass' ? 'IB 인강' : 'One Point';
  const trackLabel = course.track === 'IB' ? 'IB DP' : course.track;
  const midLabel = course.type === 'pass' ? trackLabel : course.programName;
  const midHref = course.type === 'pass' ? listHref : `/one-point/#${course.program}`;
  document.getElementById('breadcrumb').innerHTML =
    `<a href="${listHref}">${listLabel}</a> &gt; <a href="${midHref}">${midLabel}</a> &gt; <a href="${listHref}">${course.subject}</a> &gt; ${course.title}`;

  document.getElementById('course-title').textContent = course.title;
  const metaText = course.type === 'pass'
    ? `${course.teacher}, ${trackLabel}, Question Bank 제공`
    : `${course.teacher}, ${course.programName}, ${course.lessons}강, 수강기간 ${course.duration}`;
  document.getElementById('course-meta').innerHTML = teacherAvatarHTML(course.teacher, 't-avatar-lg') + `<span>${metaText}</span>`;

  document.getElementById('price-el').innerHTML = course.type === 'pass'
    ? (course.price || '가격 문의')
    : `₩000,000 <span class="unit">/ ${course.duration} 과정</span>`;
  const tagBadgeEl = document.getElementById('tag-badge');
  tagBadgeEl.textContent = course.type === 'pass' ? '' : `One Point, ${course.programName}`;
  tagBadgeEl.style.display = course.type === 'pass' ? 'none' : '';

  document.getElementById('intro-text').textContent = course.type === 'pass'
    ? `${course.subject} ${course.level ? course.level + ' ' : ''}전체 범위를 개념 설명부터 문제 풀이까지 체계적으로 다루는 PASS 온라인 강의입니다. Signature 교재와 함께 학습하면 효과가 극대화됩니다.`
    : `${course.programDesc}`;
  document.getElementById('target-text').textContent = course.type === 'pass'
    ? `IB DP Y12~13 ${course.subject} ${course.level} 수강생, 개념 정리와 문제풀이를 함께 준비하고 싶은 학생`
    : `${course.subject} ${course.programName} 대비가 필요한 IB DP 학생`;
  document.getElementById('goal-text').textContent = course.type === 'pass'
    ? `${course.subject} ${course.level ? course.level + ' ' : ''}전 범위 개념 이해 및 시험 유형별 문제 해결 능력 확보`
    : `${course.programName} 시험 범위에 맞춘 실전 감각 확보`;

  document.getElementById('curriculum-list').innerHTML = genericCurriculum(course).map(u => `
    <div class="curriculum-item">
      <div><span class="curriculum-title">${u.title}</span>${u.desc ? `<p class="curriculum-desc">${u.desc}</p>` : ''}</div>
      ${u.lessons ? `<span class="lessons">${u.lessons} lessons</span>` : ''}
    </div>
  `).join('');

  const faq1 = course.type === 'pass'
    ? ['단건 구매도 가능한가요?', 'PASS 구독 없이 이 강의만 단건으로 구매하실 수 있습니다.']
    : ['One Point는 PASS 구독이 있어야 신청할 수 있나요?', 'PASS 구독 여부와 관계없이 신청 가능합니다. 정해진 수강기간 동안만 이용하는 별도 상품입니다.'];
  const faq2 = course.type === 'pass'
    ? ['Question Bank는 몇 회까지 신청할 수 있나요?', 'PASS 구독 기준 매월 2회까지 과목별로 신청할 수 있습니다.']
    : ['수강기간이 끝나면 다시 볼 수 없나요?', `${course.duration} 수강기간 동안 반복 시청이 가능하며, 기간 종료 후에는 접근이 제한됩니다.`];
  document.getElementById('faq1-q').innerHTML = `${faq1[0]} <i class="ti ti-chevron-down" aria-hidden="true"></i>`;
  document.getElementById('faq1-a').textContent = faq1[1];
  document.getElementById('faq2-q').innerHTML = `${faq2[0]} <i class="ti ti-chevron-down" aria-hidden="true"></i>`;
  document.getElementById('faq2-a').textContent = faq2[1];

  function courseCartItem() {
    return {
      title: course.title,
      meta: course.type === 'pass'
        ? `${course.track}, ${course.subject}${course.level ? ' ' + course.level : ''}`
        : `${course.programName}, ${course.subject}`
    };
  }
  function addCourseOnly() { addToCart([courseCartItem()]); }
  function buyNow() { addToCart([courseCartItem()], { redirect: true }); }
