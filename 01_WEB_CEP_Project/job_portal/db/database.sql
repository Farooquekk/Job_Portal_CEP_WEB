-- Student Job Portal - Database Schema

CREATE DATABASE IF NOT EXISTS job_portal ;
USE job_portal;


-- USERS TABLE 
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,          -- stored as hashed 
    role ENUM('student', 'employer', 'admin') NOT NULL,
    is_banned TINYINT(1) DEFAULT 0,          -- admin can baned users
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- JOBS TABLE (will be posted by employers)

CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('part-time', 'internship', 'full-time') NOT NULL,
    location VARCHAR(100) NOT NULL,
    deadline DATE NOT NULL,                  -- expired jobs will be hidden from students
    is_deleted TINYINT(1) DEFAULT 0,         -- soft delete (admin/employer can remove)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
);


-- APPLICATIONS TABLE (students apply to jobs)

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    job_id INT NOT NULL,
    cover_note TEXT,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY no_duplicate (student_id, job_id)   -- prevents duplicate applications
);


-- SEED DATA - Default Admin Account
-- Password: admin123  hashed one 

INSERT INTO users (full_name, email, password, role) VALUES
('Admin', 'admin@jobportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
