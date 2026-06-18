-- ============================================================
-- Student Information Management System - Tanzania Schools
-- CP 222: Open Source Technologies Assignment
-- ============================================================

CREATE DATABASE IF NOT EXISTS student_ims CHARACTER SET utf8 COLLATE utf8_general_ci;
USE student_ims;

-- -------------------------------------------------------
-- Users table (mandatory user management module)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','teacher','staff') DEFAULT 'staff',
    full_name   VARCHAR(100) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- Schools table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS schools (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    region      VARCHAR(100) NOT NULL,
    district    VARCHAR(100) NOT NULL,
    type        ENUM('primary','secondary') NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- Students table
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    reg_number      VARCHAR(30)  NOT NULL UNIQUE,
    first_name      VARCHAR(70)  NOT NULL,
    last_name       VARCHAR(70)  NOT NULL,
    date_of_birth   DATE         NOT NULL,
    gender          ENUM('Male','Female') NOT NULL,
    school_id       INT          NOT NULL,
    class_name      VARCHAR(20)  NOT NULL,
    parent_name     VARCHAR(150) NOT NULL,
    parent_phone    VARCHAR(20)  NOT NULL,
    address         TEXT,
    photo           VARCHAR(255) DEFAULT NULL,
    status          ENUM('active','inactive','graduated','transferred') DEFAULT 'active',
    enrolled_at     DATE         NOT NULL,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- Seed data
-- -------------------------------------------------------
INSERT INTO schools (name, region, district, type) VALUES
('Mwalimu Nyerere Primary School',  'Dar es Salaam', 'Kinondoni',  'primary'),
('Uhuru Mixed Primary School',       'Dar es Salaam', 'Ilala',      'primary'),
('Tambaza High School',              'Dar es Salaam', 'Kinondoni',  'secondary'),
('Jangwani Secondary School',        'Dar es Salaam', 'Ilala',      'secondary'),
('Kilimanjaro Primary School',       'Kilimanjaro',   'Moshi Urban','primary');

-- Default admin user (password: Admin@1234)
INSERT INTO users (username, email, password, role, full_name) VALUES
('admin', 'admin@studentims.ac.tz',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- Admin@1234
 'admin', 'System Administrator');

-- Sample students
INSERT INTO students (reg_number, first_name, last_name, date_of_birth, gender, school_id, class_name, parent_name, parent_phone, address, enrolled_at) VALUES
('STD-2024-0001','Amina',  'Hassan',  '2010-03-15','Female',1,'Std 5','Hassan Juma',   '+255712345678','Kinondoni, DSM','2024-01-10'),
('STD-2024-0002','Juma',   'Mwangi',  '2009-07-22','Male',  1,'Std 6','Mwangi Otieno', '+255722456789','Mwenge, DSM',  '2024-01-10'),
('STD-2024-0003','Fatuma', 'Said',    '2011-11-05','Female',2,'Std 4','Said Ali',      '+255733567890','Ilala, DSM',   '2024-01-10'),
('STD-2024-0004','David',  'Mkwawa',  '2008-01-18','Male',  3,'Form 2','Mkwawa Peter',  '+255744678901','Kinondoni, DSM','2024-01-10'),
('STD-2024-0005','Zuhura', 'Kombo',   '2007-09-30','Female',4,'Form 3','Kombo Rashid',  '+255755789012','Ilala, DSM',   '2024-01-10');
