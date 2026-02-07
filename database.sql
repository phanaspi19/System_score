-- ======================================
-- Score Management System Database
-- ======================================

-- Disable foreign key checks to allow dropping tables
SET FOREIGN_KEY_CHECKS = 0;

-- Drop existing tables (in reverse order of dependencies)
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS student_promotion;
DROP TABLE IF EXISTS marks;
DROP TABLE IF EXISTS exams;
DROP TABLE IF EXISTS student_attendance;
DROP TABLE IF EXISTS student_schedule;
DROP TABLE IF EXISTS manage_subjects;
DROP TABLE IF EXISTS parents;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS class_types;
DROP TABLE IF EXISTS sub_programs;
DROP TABLE IF EXISTS main_programs;
DROP TABLE IF EXISTS academic_years;
DROP TABLE IF EXISTS roles;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ======================================
-- Create Database
-- ======================================
CREATE DATABASE IF NOT EXISTS score_management;
USE score_management;

-- Disable foreign key checks for creation
SET FOREIGN_KEY_CHECKS = 0;

-- ======================================
-- 2. Roles
-- ======================================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL
);

INSERT INTO roles (role_name) VALUES 
('Admin'), ('Student'), ('Teacher'), ('Parent');

-- ======================================
-- 3. Academic Years
-- ======================================
CREATE TABLE academic_years (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year_name VARCHAR(50) NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('active','inactive') DEFAULT 'active'
);

INSERT INTO academic_years (year_name, start_date, end_date, status) VALUES
('2025-2026', '2025-09-01', '2026-06-30', 'active');

-- ======================================
-- 4. Main Programs
-- ======================================
CREATE TABLE main_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    program_name VARCHAR(100) NOT NULL,
    description TEXT
);

INSERT INTO main_programs (program_name, description) VALUES
('#ពិត', 'General Education Program'),
('#សង្គម', 'Social Science Program');

-- ======================================
-- 5. Sub Programs
-- ======================================
CREATE TABLE sub_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    main_program_id INT NOT NULL,
    sub_program_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (main_program_id) REFERENCES main_programs(id)
);

INSERT INTO sub_programs (main_program_id, sub_program_name) VALUES
(1, 'Secondary'),
(1, 'High School'),
(2, 'Secondary'),
(2, 'High School');

-- ======================================
-- 6. Class Types
-- ======================================
CREATE TABLE class_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(50) NOT NULL
);

INSERT INTO class_types (type_name) VALUES
('Full Day'), ('Half Day');

-- ======================================
-- 7. Classes
-- ======================================
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    sub_program_id INT NOT NULL,
    class_type_id INT NOT NULL,
    grade_level VARCHAR(50),
    manage_section VARCHAR(100),
    FOREIGN KEY (sub_program_id) REFERENCES sub_programs(id),
    FOREIGN KEY (class_type_id) REFERENCES class_types(id)
);

INSERT INTO classes (class_name, sub_program_id, class_type_id, grade_level, manage_section) VALUES
('12A', 2, 1, '12 ពិត', 'Mr. Kem'),
('12B', 2, 1, '12 ពិត', 'Ms. Srey'),
('12C', 2, 1, '12 សង្គម', 'Mr. Visal'),
('11A', 2, 1, '11 ពិត', 'Mr. Rithy'),
('10A', 1, 1, '10 ពិត', 'Ms. Dany');

-- ======================================
-- 8. Teachers
-- ======================================
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender ENUM('Male','Female'),
    phone VARCHAR(20),
    email VARCHAR(100)
);

INSERT INTO teachers (name, gender, phone, email) VALUES
('Mr. Kem', 'Male', '012-111-111', 'kem@school.com'),
('Ms. Srey', 'Female', '012-222-222', 'srey@school.com'),
('Mr. Visal', 'Male', '012-333-333', 'visal@school.com'),
('Mr. Rithy', 'Male', '012-444-444', 'rithy@school.com'),
('Ms. Dany', 'Female', '012-555-555', 'dany@school.com');

-- ======================================
-- 9. Subjects
-- ======================================
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    description TEXT
);

INSERT INTO subjects (subject_name, description) VALUES
('Math', 'Mathematics'),
('Physic', 'Physics'),
('Chemistry', 'Chemistry'),
('Biology', 'Biology'),
('Khmer Literature', 'Khmer Language'),
('English', 'English Language'),
('History', 'History'),
('Geography', 'Geography');

-- ======================================
-- 10. Manage Subjects
-- ======================================
CREATE TABLE manage_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    class_id INT NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id),
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

INSERT INTO manage_subjects (subject_id, teacher_id, class_id) VALUES
(1, 1, 1), (2, 1, 1),
(1, 2, 2), (3, 2, 2),
(4, 3, 3), (5, 3, 3),
(6, 4, 4), (7, 4, 4),
(8, 5, 5);

-- ======================================
-- 11. Parents
-- ======================================
CREATE TABLE parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100)
);

INSERT INTO parents (father_name, mother_name, phone, email) VALUES
('Mr. Sok', 'Mrs. Srey', '012-111-001', 'sok@email.com'),
('Mr. Heng', 'Mrs. Lina', '012-111-002', 'heng@email.com'),
('Mr. Chhay', 'Mrs. Vannak', '012-111-003', 'chhay@email.com');

-- ======================================
-- 12. Students
-- ======================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    dob DATE,
    gender ENUM('Male','Female'),
    class_id INT NOT NULL,
    parent_id INT,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (parent_id) REFERENCES parents(id)
);

INSERT INTO students (first_name, last_name, dob, gender, class_id, parent_id) VALUES
('Sok', 'Sreymom', '2008-05-15', 'Female', 1, 1),
('Kimheng', 'Ratha', '2008-06-20', 'Male', 1, 1),
('Visal', 'Sokun', '2008-07-10', 'Male', 2, 2),
('Sreynoy', 'Pich', '2008-08-05', 'Female', 2, 2),
('Rithy', 'Vathanak', '2008-09-12', 'Male', 3, 3);

-- ======================================
-- 13. Student Schedule
-- ======================================
CREATE TABLE student_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    schedule_time TIME,
    day_of_week ENUM('Mon','Tue','Wed','Thu','Fri','Sat'),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

INSERT INTO student_schedule (student_id, subject_id, class_id, schedule_time, day_of_week) VALUES
(1, 1, 1, '07:00:00', 'Mon'), (1, 2, 1, '08:00:00', 'Mon'),
(2, 1, 1, '07:00:00', 'Mon'), (2, 2, 1, '08:00:00', 'Mon'),
(3, 4, 2, '09:00:00', 'Tue'), (3, 5, 2, '10:00:00', 'Tue');

-- ======================================
-- 14. Student Attendance
-- ======================================
CREATE TABLE student_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE,
    status ENUM('Present','Absent','Late'),
    FOREIGN KEY (student_id) REFERENCES students(id)
);

INSERT INTO student_attendance (student_id, date, status) VALUES
(1, '2025-01-20', 'Present'),
(2, '2025-01-20', 'Present'),
(3, '2025-01-20', 'Late'),
(1, '2025-01-21', 'Present'),
(2, '2025-01-21', 'Absent');

-- ======================================
-- 15. Exams
-- ======================================
CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(100),
    exam_type ENUM('Monthly','Semester'),
    class_id INT NOT NULL,
    exam_date DATE,
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

INSERT INTO exams (exam_name, exam_type, class_id, exam_date) VALUES
('Monthly Test Jan', 'Monthly', 1, '2025-01-25'),
('Semester 1 Exam', 'Semester', 1, '2025-06-15'),
('Monthly Test Jan', 'Monthly', 2, '2025-01-25');

-- ======================================
-- 16. Marks
-- ======================================
CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    subject_id INT NOT NULL,
    mark DECIMAL(5,2),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

INSERT INTO marks (student_id, exam_id, subject_id, mark) VALUES
(1, 1, 1, 85.5),
(1, 1, 2, 92.0),
(2, 1, 1, 78.0),
(2, 1, 2, 88.5),
(3, 1, 4, 90.0),
(3, 1, 5, 75.5);

-- ======================================
-- 17. Student Promotion
-- ======================================
CREATE TABLE student_promotion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    from_class_id INT NOT NULL,
    to_class_id INT NOT NULL,
    promotion_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (from_class_id) REFERENCES classes(id),
    FOREIGN KEY (to_class_id) REFERENCES classes(id)
);

-- ======================================
-- 18. Users
-- ======================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Password: admin123
INSERT INTO users (username, password, role_id) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Teacher login: teacher / teacher123
INSERT INTO users (username, password, role_id) VALUES 
('teacher', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3);

-- ======================================
-- 19. Settings
-- ======================================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50),
    setting_value VARCHAR(255)
);

INSERT INTO settings (setting_key, setting_value) VALUES
('school_name', 'My School Cambodia'),
('school_logo', 'logo.png'),
('timezone', 'Asia/Phnom_Penh');

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
