<?php
session_start();
require_once "db.php";

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, plan FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['plan'] = $user['plan'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "User not found!";
    }

    $stmt->close();
}
?>

<link rel="stylesheet" href="style.css">

<div class="auth-container">
    <div class="auth-box">
        <h2>Login</h2>

        <?php if($error): ?>
            <p style="color:red; text-align:center;"><?=$error?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="auth-link">
            Don't have an account?
            <a href="register.php">Register</a>
        </div>
    </div>
</div>