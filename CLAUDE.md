# fnj-salary — 에이전트 작업 지침

기존 PHP 웹(급여 관리)을 수정하는 레포. 새로 짜는 게 아니라 **기존 동작을 보존하며 고친다**.

## 구조
- `src/` 기존 PHP 소스 · `db/migrations/` 변경 SQL · `docs/` 현재 상태 문서 · `ops/` 배포 절차
- 시스템 개요: [docs/architecture.md](docs/architecture.md), DB: [docs/database.md](docs/database.md), 배포: [ops/deploy.md](ops/deploy.md)

## 수정 원칙
- 고치기 전에 해당 파일의 인코딩(UTF-8/EUC-KR)·줄바꿈(CRLF/LF)을 확인하고 그대로 유지한다.
- 변경은 최소 범위로. 요청 없는 리팩터링·포맷 정리·PHP 버전 업 문법 도입 금지(운영 PHP 버전 기준).
- `include`/`require` 경로, 전역 변수, 세션 키는 여러 파일이 공유할 수 있으니 바꾸기 전에 전체 grep.
- 급여 계산 로직 수정 시 변경 전/후 계산 결과를 같은 입력으로 비교해 보고한다.

## DB·데이터
- 조회(SELECT/SHOW/DESCRIBE/EXPLAIN)만 자유, 대량 테이블은 LIMIT.
- INSERT/UPDATE/DELETE/ALTER/DROP 은 쿼리를 보여주고 명시 승인 후. 스키마 변경은 `db/migrations/` 에 되돌림 SQL 과 함께 둔다.
- 급여 데이터는 개인정보다. 실데이터를 로그·문서·이슈에 옮기지 않는다.

## 문서
- `docs/` 에는 "현재 어떻게 되어 있는가"만. 진행 상황·TODO 는 이슈로.
- 비밀값은 어디에도 쓰지 않는다(레포·문서·remote URL).
