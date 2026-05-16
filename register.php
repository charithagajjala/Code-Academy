<?php
session_start();
require_once "db.php";

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $error = "Email already registered!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (username,email,password,plan) VALUES (?,?,?,'free')");
        $stmt->bind_param("sss", $username, $email, $password);

        if($stmt->execute()){
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="auth-container">
    <div class="auth-box">
        <h2>Register</h2>

        <?php if($error): ?>
            <p style="color:red; text-align:center;"><?=$error?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <!-- 👇 LOGIN LINK BELOW FORM -->
        <div class="auth-link">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>
</div>