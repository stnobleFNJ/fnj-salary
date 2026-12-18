# 시스템 구조

> 소스 반입 후 실측값으로 채운다. 확인 안 된 항목은 `확인 필요`로 둔다.

## 운영 환경
| 항목 | 값 |
|---|---|
| 운영 URL | 확인 필요 |
| 서버 / 호스팅 | cafe24 웹호스팅 `fnjdigital.cafe24.com` (FTP, 웹 루트 `/www`, SSH 셸 차단 `.shelldenied`) |
| 웹 서버 | 확인 필요 (Apache / Nginx) |
| PHP 버전 | 확인 필요 |
| DB | MariaDB 10.1.13, utf8 / utf8_general_ci → [database.md](database.md) |
| 소스 인코딩 | UTF-8 (`admin/lib/dbConf.html`, `lib/user_conf.html` 확인). 서버 파일명 일부는 EUC-KR |
| 프레임워크 | 확인 필요 (순수 PHP / CodeIgniter / Laravel …) |

## 디렉터리 구성 (`src/`)
| 경로 | 역할 |
|---|---|
| | |

## 공통 파일
- 설정·DB 접속: `admin/lib/dbConf.html` (폴더명 `admin`/`admin2022` 기준으로 접속 정보 분기, 연결 `$cCon`…, `$fnjCon`)
- 공통 include(헤더/푸터/함수): 
- 로그인·세션 처리: 

## 주요 화면
| 화면 | 파일 | 설명 |
|---|---|---|
| | | |
