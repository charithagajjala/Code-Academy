<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $new = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id = $_SESSION['id'];
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $new, $id);
    if($stmt->execute()){
        echo "<p style='color:green; text-align:center;'>Password Updated!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Update failed!</p>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST" class="form">
    <h2>Change Password</h2>
    <input type="password" name="password" required>
    <button type="submit">Update</button>
</form>