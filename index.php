<?php
require_once "db.php";
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <h2>CodeAcademy</h2>
    <div>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div style="text-align:center; padding:100px 20px;">
    <h1>Subscription Based Programming Learning Platform</h1>
    <p>Learn C, C++, Java, and Python in a structured way.</p>

    <?php if(!isset($_SESSION['user'])): ?>
        <a href="register.php" class="btn">Get Started</a>
    <?php else: ?>
        <a href="dashboard.php" class="btn">Go to Dashboard</a>
    <?php endif; ?>
</div>

<div class="footer">
    © 2026 CodeAcademy | Subscription Based Learning Platform
</div>