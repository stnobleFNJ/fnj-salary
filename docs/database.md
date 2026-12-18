# DB 구조

> 운영 DB 에서 조회(SHOW TABLES / DESCRIBE)로 확인한 값만 적는다. 급여 실데이터는 적지 않는다.

## 접속
- 엔진·버전: MariaDB 10.1.13, 문자셋 utf8 / utf8_general_ci
- 접속 정보 위치: 서버 `admin/lib/dbConf.html` (값은 레포에 두지 않는다)

| 연결 변수 | 호스트 | DB | 테이블 수(2026-12-14) |
|---|---|---|---|
| `$cCon` 계열 | `localhost` (외부: `fnjdigital.cafe24.com`) | `fnjdigital` | 378 |
| `$fnjCon` | `fnjdev.cafe24.com` | `fnjdev` | 438 |

두 DB 모두 외부 3306 접속 허용 상태.

## 테이블
| 테이블 | 용도 | 비고 |
|---|---|---|
| | | |

## 변경 이력
스키마 변경은 `db/migrations/` 의 SQL 파일로 관리한다.
