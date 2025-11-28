/* ===========================================================
   1) Ajouter la colonne `group` dans users si elle n'existe pas
   =========================================================== */
SET @exists := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'group'
);

SET @sql := IF(
    @exists = 0,
    'ALTER TABLE users ADD COLUMN `group` VARCHAR(10) DEFAULT NULL;',
    'SELECT ''Column `group` already exists in users.'';'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

/* ===========================================================
   1.1) Ajouter la colonne `first_login` dans users si elle n'existe pas
   =========================================================== */
SET @exists := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'first_login'
);

SET @sql := IF(
    @exists = 0,
    'ALTER TABLE users ADD COLUMN `first_login` TINYINT(1) DEFAULT 1;',
    'SELECT ''Column `first_login` already exists in users.'';'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


/* ===========================================================
   2) Ajouter colonne course_id dans courses si elle n'existe pas
   =========================================================== */
SET @exists := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'courses'
      AND COLUMN_NAME = 'course_id'
);

SET @sql := IF(
    @exists = 0,
    'ALTER TABLE courses ADD COLUMN course_id VARCHAR(10) NOT NULL DEFAULT '''' AFTER id;',
    'SELECT ''Column course_id already exists in courses.'';'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


/* ===========================================================
   3) Insérer les utilisateurs tests
   =========================================================== */
INSERT IGNORE INTO users (id, name, email, role, `group`, password) VALUES
(1, 'Alice', 'alice@example.com', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Bob', 'bob@example.com', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(3, 'Charlie', 'charlie@example.com', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(4, 'Diana', 'diana@example.com', 'student', 'G2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(5, 'Eve', 'eve@example.com', 'student', 'G1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

(101, 'Prof. John', 'john@example.com', 'professor', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(102, 'Prof. Jane', 'jane@example.com', 'professor', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(103, 'Prof. Smith', 'smith@example.com', 'professor', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),

(1001, 'Admin User', 'admin@example.com', 'admin', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


/* ===========================================================
   4) Insérer les cours tests
   =========================================================== */
INSERT IGNORE INTO courses (id, course_id, name, `group`) VALUES
(1, 'MATH', 'Math', 'G1'),
(2, 'PHYS', 'Physique', 'G2'),
(3, 'INFO', 'Informatique', 'G1'),
(4, 'CHIM', 'Chimie', 'G2');


/* ===========================================================
   5) Insérer les sessions de présence tests
   =========================================================== */
INSERT IGNORE INTO attendance_sessions (id, course_id, session_date, status) VALUES
(1, 1, CURDATE(), 'open'),
(2, 2, CURDATE(), 'open'),
(3, 3, CURDATE(), 'closed'),
(4, 4, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'open');
