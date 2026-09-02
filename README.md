# FocusOn LearnDash MVP

기존 WordPress/LearnDash 데이터를 유지하면서 FocusOn 정적 프로토타입을 커스텀 테마로 전환하는 MVP입니다. LearnDash가 없는 로컬 환경에서는 호환 어댑터가 샘플 Course/Lesson/Topic과 진도를 제공하며, 운영 환경에서는 실제 LearnDash 함수로 자동 전환됩니다.

## 실행

```bash
cp .env.example .env
docker compose up -d
docker compose logs -f setup
```

- 공개 데모: https://focuson-demo.devfor.link
- 로컬 포트: http://localhost:8088 (WordPress URL은 공개 데모 주소 기준)
- 관리자: `admin` / `focuson-demo`
- 학생: `student` / `focuson-demo`

데모 자격 증명은 로컬 전용입니다. 외부에 공개되는 환경에서는 반드시 변경하십시오.

## 현재 MVP 범위

- FocusOn 홈페이지와 모바일 반응형 내비게이션
- WordPress 로그인/로그아웃
- 학생별 내 강의실 및 진도율
- Course 커리큘럼
- Lesson/Topic 학습 화면
- nonce 보호 완료 처리 및 재로그인 후 진도 유지
- LearnDash가 없을 때 `ldlms/v2` 형태의 CPT REST API
- 실제 LearnDash 설치 시 공식 조회/진도 함수 사용

상세 구조와 운영 절차는 `docs/`를 참고하십시오.
