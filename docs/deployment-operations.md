# 배포·운영 매뉴얼

## 로컬 실행

1. `.env.example`을 `.env`로 복사하고 로컬 비밀번호를 설정합니다.
2. `docker compose up -d`를 실행합니다.
3. `docker compose logs setup`에서 seed 완료를 확인합니다.
4. `https://focuson-demo.devfor.link`에 접속합니다. Traefik을 사용하지 않는 별도 로컬 환경에서는 WordPress `home`과 `siteurl`을 로컬 주소로 변경합니다.

## 운영 적용 전 준비

1. 운영 WordPress 파일과 DB를 모두 백업하고 복구 리허설을 수행합니다.
2. 운영과 동일한 PHP, WordPress, LearnDash 및 연계 플러그인 버전의 스테이징을 만듭니다.
3. 이 저장소의 `focuson` 테마와 `focuson-lms-bridge` 플러그인을 스테이징에 설치합니다.
4. 캐시·보안 플러그인을 포함한 상태에서 테마를 활성화합니다.
5. 관리자, 신규 학생, 수강 중 학생, 완강 학생 계정으로 acceptance test를 실행합니다.

`FOCUSON_ENABLE_DEMO`는 로컬 Docker 전용입니다. 스테이징·운영 `wp-config.php`에는 정의하지 마십시오. 브릿지 플러그인은 활성화 시 페이지, 사용자 또는 강좌를 자동 생성하지 않습니다. 운영의 로그인/내 강의실 페이지는 관리자에서 검수 후 수동 생성·지정합니다.

## 운영 배포

1. 수강이 적은 시간대로 점검 시간을 공지합니다.
2. 직전 DB 백업과 현재 테마 파일 백업을 생성합니다.
3. 플러그인을 먼저 설치·활성화하고 오류 로그를 확인합니다.
4. FocusOn 테마를 활성화합니다. 기존 고정링크 구조는 변경하지 않습니다.
5. 홈페이지, 로그인, 내 강의실, 대표 Course/Lesson/Topic, 진도 완료를 smoke test합니다.
6. CDN 및 페이지 캐시를 삭제합니다. 로그인 사용자 페이지와 REST nonce 응답은 캐시에서 제외합니다.

## 롤백

치명적 오류가 있으면 이전 테마를 다시 활성화합니다. 이 프로젝트는 기존 LearnDash 데이터 스키마를 변경하지 않으므로 정상적인 테마 롤백에는 DB 복원이 필요하지 않습니다. 진도 쓰기 이상으로 데이터가 변경된 경우에만 검증된 직전 DB 백업을 복구합니다.

## 운영 모니터링

- WordPress/PHP error log와 REST 4xx/5xx 비율
- 로그인 실패 급증
- 진도 완료 전후 불일치 신고
- 모바일 영상 재생과 완료 버튼 오류
- LearnDash/WordPress 업데이트 전 스테이징 회귀 테스트
