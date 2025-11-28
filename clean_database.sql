-- SQL script to clean the attendance_system database by removing all data from all tables
-- Execute this in phpMyAdmin under the attendance_system database
-- WARNING: This will permanently delete all data in the database!

-- Disable foreign key checks to avoid constraint errors during deletion
SET FOREIGN_KEY_CHECKS = 0;

-- Truncate (empty) all tables
TRUNCATE TABLE justifications;
TRUNCATE TABLE attendance_sessions;
TRUNCATE TABLE courses;
TRUNCATE TABLE users;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Optional: Reset auto-increment counters to 1
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE courses AUTO_INCREMENT = 1;
ALTER TABLE attendance_sessions AUTO_INCREMENT = 1;
ALTER TABLE justifications AUTO_INCREMENT = 1;
