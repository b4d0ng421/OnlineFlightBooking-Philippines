-- Earlines payment security migration (run once in phpMyAdmin on database ofbsphp).
-- Back up your database first. Existing stored card numbers are discarded by this migration.
ALTER TABLE payment DROP PRIMARY KEY;
ALTER TABLE payment DROP COLUMN card_no;
ALTER TABLE payment ADD COLUMN payment_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;
ALTER TABLE payment ADD COLUMN payment_reference VARCHAR(32) NOT NULL DEFAULT '' AFTER payment_id;
ALTER TABLE payment ADD COLUMN payment_status VARCHAR(20) NOT NULL DEFAULT 'SIMULATED' AFTER amount;
ALTER TABLE payment ADD COLUMN payment_method VARCHAR(20) NOT NULL DEFAULT 'DEMO' AFTER payment_status;
ALTER TABLE payment ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER payment_method;
UPDATE payment SET payment_reference = CONCAT('LEGACY-', payment_id);
ALTER TABLE payment ADD UNIQUE KEY payment_reference (payment_reference);
