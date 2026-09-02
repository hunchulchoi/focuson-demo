# WordPress 테마 구조

## 목적

`focuson`은 기존 LearnDash 콘텐츠와 회원 데이터를 변경하지 않고 화면만 교체하는 커스텀 테마입니다. LMS 데이터 접근은 `FocusOn_LMS_Bridge`를 거쳐 테마와 LearnDash의 결합도를 낮춥니다.

## 템플릿

| 파일 | 역할 |
| --- | --- |
| `front-page.php` | 프로토타입 기반 홈페이지, 프로그램·로드맵·강사진·CTA |
| `page-my-courses.php` | 로그인 학생의 수강 강좌와 진도율 |
| `single-sfwd-courses.php` | 강좌 소개와 전체 Lesson/Topic 커리큘럼 |
| `template-learning.php` | Lesson/Topic 공통 학습 셸, 목차, 완료 처리 |
| `single-sfwd-lessons.php` | Lesson 진입점 |
| `single-sfwd-topic.php` | Topic 진입점 |
| `page.php` | 로그인 등 일반 페이지 |
| `templates/prototype.php` | Toss 컨셉 서브페이지. slug로 `template-parts/prototype/{slug}.html`을 읽음 |
| `header.php`, `footer.php` | 공통 내비게이션과 운영 정보 |

## 자산과 반응형

- `assets/css/tokens.css`, `base.css`, `components.css`: Toss 컨셉 원본 스타일
- `assets/css/wp-pages.css`: LMS/콘텐츠 페이지 오버레이
- `assets/css/prototype-extra.css`: 서브페이지 전용 스타일
- `assets/css/ib-wiki.css`: IB Wiki 랜딩 전용 다크 히어로 스타일
- `assets/js/app.js`: 모바일 메뉴, 메가메뉴, 홈 탭, 장바구니 배지
- `assets/js/prototype-data.js`, `prototype-core.js`, `pages/{slug}.js`: 컨셉 서브페이지 데이터와 동작
- 640px 이하에서 단일 열, 학습 목차는 가로 스크롤로 전환
- `prefers-reduced-motion`을 존중하고 키보드용 본문 바로가기를 제공

## 커스터마이징 원칙

운영 콘텐츠는 템플릿에 하드코딩하지 않고 WordPress/LearnDash에서 조회합니다. 홈페이지 마케팅 문구는 현재 MVP에서 템플릿에 있으며 운영 인수 전 Customizer 또는 ACF 필드화할 수 있습니다.

