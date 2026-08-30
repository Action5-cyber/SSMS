<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Create Database
$conn->query("CREATE DATABASE IF NOT EXISTS ssms");
$conn->select_db("ssms");

// 2. Create Students Table
$conn->query("CREATE TABLE IF NOT EXISTS students (
    admission_no VARCHAR(20) PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    gender VARCHAR(10),
    class_name VARCHAR(50),
    stream VARCHAR(50),
    parent_phone VARCHAR(20),
    roll_no INT,
    photo VARCHAR(255) DEFAULT 'uploads/default_passport.jpg'
)");

// 3. Create Exams Table
$conn->query("CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(100) NOT NULL,
    term VARCHAR(20),
    year INT,
    holiday_assignment TEXT,
    closing_date VARCHAR(50),
    opening_date VARCHAR(50)
)");

// 4. Create Marks Table
$conn->query("CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admission_no VARCHAR(20),
    exam_id INT,
    subject_name VARCHAR(50),
    score INT,
    FOREIGN KEY (admission_no) REFERENCES students(admission_no) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
)");

// 5. Insert Sample Student with Parent Phone
$conn->query("INSERT IGNORE INTO students VALUES ('ADM-001', 'John Doe', 'Male', 'Form 4', 'Blue', '+254700000000', 1, 'uploads/default_passport.jpg')");

// 6. Insert Sample Exam with Holiday Details
$conn->query("INSERT IGNORE INTO exams (id, exam_name, term, year, holiday_assignment, closing_date, opening_date) 
VALUES (1, 'End of Term 2 Exam', 'Term 2', 2026, 'Complete Mathematics revision booklet and Kiswahili set-book essays.', '14th August 2026', '7th September 2026')");

// 7. Insert Sample Marks
$conn->query("DELETE FROM marks WHERE admission_no='ADM-001' AND exam_id=1");
$conn->query("INSERT INTO marks (admission_no, exam_id, subject_name, score) VALUES
    ('ADM-001', 1, 'Mathematics', 84),
    ('ADM-001', 1, 'English', 76),
    ('ADM-001', 1, 'Kiswahili', 71),
    ('ADM-001', 1, 'Physics', 80),
    ('ADM-001', 1, 'Chemistry', 68),
    ('ADM-001', 1, 'Biology', 75)");

echo "<h2 style='color: green;'>Database 'ssms' and all tables configured successfully!</h2>";
echo "<p><a href='reportcard.php'>1. Open Report Card</a></p>";
echo "<p><a href='send_sms.php?text=RESULT%20ADM-001&from=+254700000000'>2. Test SMS Results Service</a></p>";
?>