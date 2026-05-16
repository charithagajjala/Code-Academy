<?php
require_once "db.php";

if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$stmt = $conn->prepare("UPDATE users SET plan = 'premium' WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$_SESSION['plan'] = "premium";

header("Location: dashboard.php");
exit();
?>