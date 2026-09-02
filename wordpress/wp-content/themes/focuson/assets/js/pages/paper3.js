document.getElementById('pd-course-p3').innerHTML = courseCardHTML(findCourse('op-paper3-math-aa'));
  // 썸네일에도 이미 "PAPER 3"가 있고 배지도 "PAPER 3"라, 카드 제목까지 있으면 같은 말이 세 번 반복돼 어수선함
  var p3Title = document.querySelector('#pd-course-p3 h3');
  if (p3Title) p3Title.remove();
