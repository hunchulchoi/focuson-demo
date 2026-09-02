document.getElementById('pd-course-phy').innerHTML = courseCardHTML(findCourse('op-paper1b-physics'));
  document.getElementById('pd-course-che').innerHTML = courseCardHTML(findCourse('op-paper1b-chemistry'));
  document.getElementById('pd-course-bio').innerHTML = courseCardHTML(findCourse('op-paper1b-biology'));
  // 썸네일과 배지에 이미 "PAPER 1B"가 있어 카드 제목까지 있으면 반복돼 어수선함
  document.querySelectorAll('.pd-course-link h3').forEach(function (el) { el.remove(); });
  initAriaTabGroup('.pd-subject-tab[role="tab"]');
