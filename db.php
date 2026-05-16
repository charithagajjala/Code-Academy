<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "codeacademy";

// Connect to MySQL server first
$conn = @new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("<h3>Database Connection Failed</h3>
         <p>Error: " . $conn->connect_error . "</p>
         <p>Please ensure your MySQL server (XAMPP) is running.</p>");
}

// Try to select the database
if (!$conn->select_db($dbname)) {
    // If database doesn't exist, redirect to setup or show message
    if (basename($_SERVER['PHP_SELF']) != 'setup_db.php') {
        die("<h3>Database Not Found</h3>
             <p>The database '<strong>$dbname</strong>' does not exist yet.</p>
             <p>Please run the setup script first: 
             <a href='setup_db.php' style='padding:10px 20px; background:#04AA6D; color:white; text-decoration:none; border-radius:5px;'>Run Setup Script</a></p>");
    }
}
?>
