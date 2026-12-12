CREATE DATABASE IF NOT EXISTS eclearance
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eclearance;

CREATE TABLE IF NOT EXISTS students (
  id_number VARCHAR(20) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100) NULL,
  last_name VARCHAR(100) NOT NULL,
  course VARCHAR(150) NOT NULL,
  year_level VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS personnel (
  personnel_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100) NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('faculty', 'clearing_officer', 'admin') NOT NULL,
  office VARCHAR(150) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (personnel_id),
  UNIQUE KEY uq_personnel_email (email)
) ENGINE=InnoDB;

INSERT IGNORE INTO students
  (id_number, first_name, middle_name, last_name, course, year_level)
VALUES
  ('2026-10001', 'Alex', 'Miguel', 'Santos', 'BS Information Technology', '1st Year'),
  ('2026-10002', 'Jamie', NULL, 'Reyes', 'BS Computer Science', '2nd Year'),
  ('2026-10003', 'Taylor', 'Anne', 'Cruz', 'BS Psychology', '3rd Year'),
  ('2026-10004', 'Morgan', NULL, 'Garcia', 'BS Foreign Service', '4th Year'),
  ('2026-10005', 'Casey', 'Marie', 'Mendoza', 'BS Business Administration', '1st Year'),
  ('2026-10006', 'Riley', 'James', 'Flores', 'BS Hospitality Management', '2nd Year'),
  ('2026-10007', 'Jordan', NULL, 'Villanueva', 'BS Tourism Management', '3rd Year'),
  ('2026-10008', 'Avery', 'Nicole', 'Bautista', 'BA Communication', '4th Year');

UPDATE students
SET course = CASE id_number
  WHEN '2026-10002' THEN 'BS Computer Science'
  WHEN '2026-10003' THEN 'BS Psychology'
  WHEN '2026-10004' THEN 'BS Foreign Service'
END
WHERE id_number IN ('2026-10002', '2026-10003', '2026-10004')
  AND course IN ('BS Accountancy', 'BS Nursing', 'BS Education');
