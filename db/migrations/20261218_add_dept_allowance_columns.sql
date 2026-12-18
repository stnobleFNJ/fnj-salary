-- 소속별 급여명세서: 전용 컬럼이 없던 수당 4종 추가
-- 대상: fnjdigital.23DB_bill_data (급여명세서 데이터)
-- 기존 금액 컬럼과 동일하게 varchar(145), NULL 허용
-- ⚠️ 운영 DB 스키마 변경 → 실행 전 승인 필요. 아직 실행하지 않음.

-- up
ALTER TABLE `23DB_bill_data`
  ADD COLUMN `s_night`   varchar(145) NULL COMMENT '야간근로수당(본사)'       AFTER `s_hy`,
  ADD COLUMN `s_holiday` varchar(145) NULL COMMENT '휴일근로수당(과학관/화폐)' AFTER `s_night`,
  ADD COLUMN `s_work`    varchar(145) NULL COMMENT '업무수당(화폐박물관)'       AFTER `s_holiday`,
  ADD COLUMN `s_lang`    varchar(145) NULL COMMENT '언어수당(화폐박물관)'       AFTER `s_work`;

-- down (rollback)
-- ALTER TABLE `23DB_bill_data`
--   DROP COLUMN `s_night`,
--   DROP COLUMN `s_holiday`,
--   DROP COLUMN `s_work`,
--   DROP COLUMN `s_lang`;
