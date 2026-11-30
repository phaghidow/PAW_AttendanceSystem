-- ATTENTION : ce script recree les tables et supprime les donnees existantes.
CREATE DATABASE IF NOT EXISTS attendance_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_system;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS attendance_records;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS justifications;
DROP TABLE IF EXISTS attendance_sessions;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  role ENUM('admin','professor','student') NOT NULL,
  `group` VARCHAR(10) DEFAULT NULL,
  password VARCHAR(255) DEFAULT NULL,
  first_login TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE courses (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_id VARCHAR(20) NOT NULL,
  name VARCHAR(160) NOT NULL,
  `group` VARCHAR(10) DEFAULT NULL,
  professor_id INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_courses_professor FOREIGN KEY (professor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE attendance_sessions (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_id INT UNSIGNED NOT NULL,
  session_date DATE NOT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_sessions_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance_records (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  session_id INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  status ENUM('present','absent','late','justified') NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_session_student (session_id, student_id),
  CONSTRAINT fk_records_session FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE CASCADE,
  CONSTRAINT fk_records_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  course_id INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  date DATE NOT NULL,
  present TINYINT(1) NOT NULL DEFAULT 0,
  absent TINYINT(1) NOT NULL DEFAULT 0,
  justified TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CONSTRAINT fk_attendance_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  CONSTRAINT fk_attendance_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE justifications (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  session_id INT UNSIGNED DEFAULT NULL,
  session_date DATE DEFAULT NULL,
  course_id INT UNSIGNED DEFAULT NULL,
  reason VARCHAR(500) DEFAULT NULL,
  file_path VARCHAR(255) DEFAULT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_justifications_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_justifications_session FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE SET NULL,
  CONSTRAINT fk_justifications_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name, email, role, `group`, password, first_login) VALUES
('Nadia Benali', 'admin@univ-alger.dz', 'admin', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Karim Haddad', 'karim.haddad@univ-alger.dz', 'professor', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Samira Kaci', 'samira.kaci@univ-alger.dz', 'professor', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Amine Boudiaf', 'amine.boudiaf@etu.univ-alger.dz', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Ines Mansouri', 'ines.mansouri@etu.univ-alger.dz', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Yacine Ferhat', 'yacine.ferhat@etu.univ-alger.dz', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Lina Bouzid', 'lina.bouzid@etu.univ-alger.dz', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Rayan Medjani', 'rayan.medjani@etu.univ-alger.dz', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Sarah Amrani', 'sarah.amrani@etu.univ-alger.dz', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Mourad Touati', 'mourad.touati@etu.univ-alger.dz', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Nour El Hadi', 'nour.elhadi@etu.univ-alger.dz', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);

INSERT INTO courses (course_id, name, `group`, professor_id) VALUES
('PAW', 'Programmation et Applications Web', 'G1', 2),
('BDD', 'Bases de Donnees', 'G1', 2),
('RES', 'Reseaux Informatiques', 'G2', 3),
('IHM', 'Interaction Homme-Machine', 'G2', 3);

INSERT INTO attendance_sessions (course_id, session_date, status) VALUES
(1, '2026-11-23', 'closed'),
(1, '2026-11-30', 'open'),
(2, '2026-11-24', 'closed'),
(3, '2026-11-25', 'closed'),
(4, '2026-11-27', 'open');

INSERT INTO attendance_records (session_id, student_id, status) VALUES
(1,4,'present'),(1,5,'present'),(1,6,'absent'),(1,7,'late'),
(2,4,'present'),(2,5,'present'),(2,6,'present'),(2,7,'absent'),
(3,4,'present'),(3,5,'absent'),(3,6,'present'),(3,7,'present'),
(4,8,'present'),(4,9,'late'),(4,10,'present'),(4,11,'absent'),
(5,8,'present'),(5,9,'present'),(5,10,'absent'),(5,11,'present');

INSERT INTO attendance (course_id, student_id, date, present, absent, justified) VALUES
(1,4,'2026-11-23',1,0,0),(1,5,'2026-11-23',1,0,0),(1,6,'2026-11-23',0,1,0),(1,7,'2026-11-23',1,0,0),
(2,4,'2026-11-24',1,0,0),(2,5,'2026-11-24',0,1,0),(2,6,'2026-11-24',1,0,0),(2,7,'2026-11-24',1,0,0),
(3,8,'2026-11-25',1,0,0),(3,9,'2026-11-25',1,0,0),(3,10,'2026-11-25',1,0,0),(3,11,'2026-11-25',0,1,0),
(4,8,'2026-11-27',1,0,0),(4,9,'2026-11-27',1,0,0),(4,10,'2026-11-27',0,1,1),(4,11,'2026-11-27',1,0,0);

INSERT INTO justifications (student_id, session_id, session_date, course_id, reason, file_path, status) VALUES
(6,1,'2026-11-23',1,'Consultation medicale','justifications/certificat-medical-yacine.pdf','approved'),
(5,3,'2026-11-24',2,'Deplacement administratif','justifications/autorisation-ines.pdf','pending'),
(11,4,'2026-11-25',3,'Absence justifiee par la famille','justifications/conge-nour.pdf','rejected'),
(10,5,'2026-11-27',4,'Convocation aux examens','justifications/convocation-mourad.pdf','pending');
