-- Create and use the database
CREATE DATABASE IF NOT EXISTS norda_institute;
USE norda_institute;

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Create performance table
CREATE TABLE IF NOT EXISTS performance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject VARCHAR(100),
    score INT,
    grade VARCHAR(2),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert sample students
INSERT INTO students (name) VALUES
('Alice Achieng'),
('Brian Otieno'),
('Cynthia Wanjiru'),
('David Kiptoo');

-- Insert sample performance data
INSERT INTO performance (student_id, subject, score, grade) VALUES
(1, 'Mathematics', 88, 'A'),
(1, 'English', 75, 'B'),
(2, 'Mathematics', 62, 'C'),
(2, 'English', 79, 'B'),
(3, 'Mathematics', 91, 'A'),
(3, 'English', 83, 'A'),
(4, 'Mathematics', 55, 'D'),
(4, 'English', 60, 'C');
