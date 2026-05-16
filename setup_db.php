<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";

// Create connection
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS codeacademy";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select database
$conn->select_db("codeacademy");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    plan ENUM('free', 'premium') DEFAULT 'free',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table users created successfully<br>";
}

// Create courses table
$sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table courses created successfully<br>";
}

// Create sections table
$sql = "CREATE TABLE IF NOT EXISTS sections (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    course_id INT(11),
    section_title VARCHAR(100) NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table sections created successfully<br>";
}

// Create lessons table
$sql = "CREATE TABLE IF NOT EXISTS lessons (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    course_id INT(11),
    section_id INT(11),
    title VARCHAR(255) NOT NULL,
    content TEXT,
    is_premium TINYINT(1) DEFAULT 0,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table lessons created successfully<br>";
}

// Create progress table
$sql = "CREATE TABLE IF NOT EXISTS progress (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50),
    course_id INT(11),
    lesson_id INT(11),
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table progress created successfully<br>";
}

// Insert sample courses if not exists
$check = $conn->query("SELECT COUNT(*) as total FROM courses");
$row = $check->fetch_assoc();
if ($row['total'] == 0) {
    $conn->query("INSERT INTO courses (id, title, description) VALUES 
        (1, 'C Programming', 'Master the fundamentals of C language.'),
        (2, 'C++ Programming', 'Learn Object Oriented Programming with C++.'),
        (3, 'Java Programming', 'Enterprise level programming with Java.'),
        (4, 'Python Programming', 'The most popular language for Data Science.')");
    echo "Sample courses inserted<br>";
}

// Insert sample sections for each course
$check = $conn->query("SELECT COUNT(*) as total FROM sections");
$row = $check->fetch_assoc();
if ($row['total'] == 0) {
    $conn->query("INSERT INTO sections (id, course_id, section_title) VALUES 
        (1, 1, 'Basics'), (2, 1, 'Control Flow'), (3, 1, 'Functions'),
        (4, 2, 'Basics'), (5, 2, 'OOP Concepts'),
        (6, 3, 'Basics'), (7, 3, 'Java OOP'),
        (8, 4, 'Basics'), (9, 4, 'Data Structures')");
    echo "Sample sections inserted<br>";
}

echo "Database setup completed successfully!";
?>
