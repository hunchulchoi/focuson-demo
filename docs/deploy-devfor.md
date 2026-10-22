# devfor.link 배포 (focuson-demo.devfor.link)

Portainer Git 스택으로 배포하는 설정. 로컬 개발용 `docker-compose.yml`과
별개로 `compose.deploy.yaml`을 사용한다.

## 트래픽 경로

```
[브라우저] ──HTTPS──► [Cloudflare edge]
                        │ CNAME → tunnel `pianist` (51dea0da-ca10-4671-87d4-f604f41f75bb)
                        ▼
                  [cloudflared 컨테이너 (host network)]
                        │ ingress: focuson-demo.devfor.link → https://localhost:443 (noTLSVerify)
                        ▼
                  [Traefik v3 :443]
                        │ Host(`focuson-demo.devfor.link`), sablier-focuson-demo@file
                        ▼
                  [Sablier] — idle 1h 후 stop / 요청 시 wakeup (wakeup-ko)
                        ▼
                  [focuson-demo-wordpress-1 (wordpress:6.8.2-php8.4-apache 베이스)]
                        │ 스택 전용 MariaDB 11.4 (db 서비스, db_data 볼륨)
```

## 구성

- `Dockerfile` — 테마 `focuson`과 플러그인 `focuson-lms-bridge`를 이미지에
  베이크. Portainer Git 스택은 상대경로 bind mount를 Portainer 컨테이너
  내부 경로로 해석하므로(빈 디렉토리가 마운트됨) 이미지 베이킹이 필수.
- `docker/theme-init.sh` — ENTRYPOINT. 컨테이너 시작마다 베이크된
  테마/플러그인을 `wp_core` 볼륨으로 동기화 후 `docker-entrypoint.sh` 실행.
  볼륨이 이미 있어도 재배포 시 최신 코드가 반영된다.
- `compose.deploy.yaml` — db + wordpress + setup 3개 서비스. 포트 노출 없음
  (Traefik이 Host 규칙으로 라우팅). `image:` 이름을 지정하지 않는다 —
  `docker compose pull`이 레지스트리 조회에 실패해 스택 업데이트가 중단되기 때문.
- `setup` 서비스에도 `WORDPRESS_CONFIG_EXTRA`를 주입한다 — 생성된
  `wp-config.php`는 이 env를 `getenv_docker()`로 런타임 eval하므로,
  wp-cli 컨테이너에서 `FOCUSON_ENABLE_DEMO` 상수가 필요하면 env가 있어야 한다
  (없으면 `wp focuson seed`가 "FOCUSON_ENABLE_DEMO is not enabled"로 실패).
- Traefik 라우터 `focuson-demo` → `Host(focuson-demo.devfor.link)`,
  web+websecure, Let's Encrypt (`letsencrypt` resolver)
- 미들웨어: `sablier-focuson-demo@file` (공유
  `/home/choi/workspace/conf/traefik/dynamic.yml`에 등록됨, group `focuson-demo`)
- `restart: "no"` — sablier 라이프사이클 표준. idle 시 db+wordpress가 함께 stop.

## Portainer 스택 변수

### 필수

| 변수 | 설명 |
| --- | --- |
| `WORDPRESS_DB_PASSWORD` | 스택 전용 MariaDB `focuson` 유저 비밀번호 |
| `WORDPRESS_DB_ROOT_PASSWORD` | 스택 전용 MariaDB root 비밀번호 |

### 선택 (기본값 있음)

| 변수 | 기본값 |
| --- | --- |
| `WORDPRESS_DB_NAME` / `WORDPRESS_DB_USER` | `focuson` / `focuson` |
| `FOCUSON_HOST` | `focuson-demo.devfor.link` |
| `TRAEFIK_NETWORK` / `TRAEFIK_CERTRESOLVER` | `traefik_default` / `letsencrypt` |

## CD — 태그 push 시 자동 리빌드

```
git push origin master                 # 커밋만으로는 배포되지 않음
git tag vX.Y.Z && git push origin vX.Y.Z
  → Forgejo repo webhook (events=push, branch_filter=refs/tags/*)
  → POST https://portainer.devfor.link/api/stacks/webhooks/<uuid>
  → Portainer 스택 auto-update: git pull + build + 재배포
```

- 스택은 `refs/heads/master`를 추적한다. 태그 push는 트리거일 뿐이며
  실제 배포 대상은 항상 master HEAD이다.
- `AutoUpdate.ForceUpdate=true` — 같은 커밋에 태그만 붙여도 재배포된다.
- `ForcePullImage=true` — mariadb 등 베이스 이미지도 갱신된다.
- webhook URL의 `<uuid>`는 인증 없는 트리거 엔드포인트 — 외부 노출 금지.
- 수동 재배포: Portainer UI → Stacks → focuson-demo → Pull and redeploy
  또는 스택 webhook URL에 POST (204=수락).

## 수동 검증

```bash
WORDPRESS_DB_PASSWORD=x WORDPRESS_DB_ROOT_PASSWORD=x \
  docker compose -f compose.deploy.yaml config --quiet   # 렌더링 OK

docker build -t focuson-demo-test .                      # 이미지 베이크 확인
curl -sI https://focuson-demo.devfor.link/               # HTTP/2 200
```

- 최초 요청 시 Sablier wakeup 페이지가 잠시 표시될 수 있다(컨테이너 기동 대기).
- 태그 push 후 `docker logs portainer --since 5m | grep focuson`으로
  pull/build/deploy 로그 확인.
