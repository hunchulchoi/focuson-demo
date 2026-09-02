# LearnDash 연동 구조

## 전환 경계

테마는 LearnDash 함수를 직접 여러 곳에서 호출하지 않고 `FocusOn_LMS_Bridge`의 다음 메서드를 사용합니다.

- `get_enrolled_courses(user_id)`
- `get_course_steps(course_id)`
- `get_course_id_for_step(step_id)`
- `get_progress(user_id, course_id)`
- `complete_step(user_id, course_id, step_id)`

LearnDash가 활성화되어 있으면 `learndash_user_get_enrolled_courses`, `learndash_get_course_steps`, `learndash_get_course_id`, `learndash_course_progress`, `learndash_process_mark_complete`를 사용합니다. 없으면 동일한 post type과 사용자 메타 기반 개발 어댑터를 사용합니다.

개발 어댑터는 `FOCUSON_ENABLE_DEMO`가 명시된 로컬 환경에서만 seed할 수 있습니다. 플러그인 활성화 훅에서는 어떤 샘플 데이터도 만들지 않습니다.

## REST API

개발 모드의 Course/Lesson/Topic은 `ldlms/v2` namespace로 공개됩니다.

- `GET /wp-json/ldlms/v2/sfwd-courses`
- `GET /wp-json/ldlms/v2/sfwd-lessons`
- `GET /wp-json/ldlms/v2/sfwd-topic`
- `GET /wp-json/ldlms/v2/sfwd-courses/{id}/steps`
- `GET /wp-json/ldlms/v2/users/{id}/course-progress`

테마 전용 안정 경계:

- `GET /wp-json/focuson/v1/me/courses`
- `GET /wp-json/focuson/v1/courses/{id}/steps`
- `POST /wp-json/focuson/v1/progress/complete`

진도 쓰기는 로그인 세션과 WordPress REST nonce가 필요합니다. HTML 폼 방식은 `admin-post.php`와 nonce를 사용합니다. 요청한 step이 course에 속하지 않으면 저장하지 않습니다.

## 기존 데이터 보존

- 운영 Course/Lesson/Topic 글과 ID를 변경하지 않습니다.
- 기존 사용자 및 user meta를 이관하거나 재생성하지 않습니다.
- LearnDash 활성 시 개발용 CPT 등록과 샘플 시드는 중단됩니다.
- LearnDash 활성 시 브릿지는 `ldlms/v2` 경로를 등록하지 않으므로 공식 REST API와 충돌하지 않습니다.
- 운영 적용 전 익명화한 스테이징 복제본에서 대표 사용자의 기존 진도율을 전후 비교해야 합니다.

## 알려진 MVP 제한

Quiz, 과제, 인증서, 그룹, drip 일정, 선행 조건, WooCommerce/결제는 MVP 학습 흐름에 포함하지 않습니다. 운영 사이트에서 해당 기능이 사용 중이면 상세 템플릿을 오픈 전에 추가 검증해야 합니다.
