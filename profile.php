<?php
require_once "db.php";

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT username, email, plan FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <h2>User Profile</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div style="max-width:500px; margin:80px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">

    <h3>Account Details</h3>
    <hr>

    <p><strong>Username:</strong> <?=$user['username']?></p>
    <p><strong>Email:</strong> <?=$user['email']?></p>
    <p><strong>Plan:</strong> <?=strtoupper($user['plan'])?></p>

</div>

<div class="footer">
    © 2026 CodeAcademy
</div>