CREATE DATABASE IF NOT EXISTS student_result_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_result_db;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','teacher') NOT NULL DEFAULT 'admin',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id VARCHAR(50) NOT NULL UNIQUE,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 department VARCHAR(100) NOT NULL,
 semester TINYINT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subjects (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 code VARCHAR(30) NOT NULL UNIQUE,
 max_marks INT NOT NULL DEFAULT 100,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS results (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 subject_id INT NOT NULL,
 marks DECIMAL(6,2) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_student_subject (student_id, subject_id),
 CONSTRAINT fk_results_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
 CONSTRAINT fk_results_subject FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

INSERT INTO users (name,email,password,role) VALUES
('Administrator','admin@resultflow.local','$2y$12$bQVxIxlJWsNB6S3g11Q/T.pqN47OIDCmOLwM3./ZtGLpudoLxLA92','admin')
ON DUPLICATE KEY UPDATE name=VALUES(name), password=VALUES(password), role=VALUES(role);

INSERT INTO subjects (name,code,max_marks) VALUES
('PHP','PHP',100),('Java','JAVA',100),('MySQL','MYSQL',100),('Web Technology','WEB',100),('Computer Fundamentals','CF',100)
ON DUPLICATE KEY UPDATE code=code;

INSERT INTO students (student_id,name,email,department,semester) VALUES
('BCA001','Demo Student','demo@example.com','BCA',5)
ON DUPLICATE KEY UPDATE student_id=student_id;

INSERT INTO results(student_id,subject_id,marks)
SELECT s.id, sub.id, 
CASE sub.code WHEN 'PHP' THEN 85 WHEN 'JAVA' THEN 78 WHEN 'MYSQL' THEN 91 WHEN 'WEB' THEN 88 ELSE 82 END
FROM students s CROSS JOIN subjects sub
WHERE s.student_id='BCA001'
ON DUPLICATE KEY UPDATE marks=VALUES(marks);
