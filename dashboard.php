<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$badgeClass = ($_SESSION['plan']=="premium") ? "premium" : "free";
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <h2>Welcome <?=$_SESSION['user']?></h2>
    <div>
        <span class="plan-badge <?=$badgeClass?>">
            <?=strtoupper($_SESSION['plan'])?>
        </span>
        
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<h2 style="text-align:center;">Available Courses</h2>

<div class="courses">
<?php
$result=$conn->query("SELECT * FROM courses");
while($row=$result->fetch_assoc()){
    echo "<div class='card'>
            <h3>".$row['title']."</h3>
            <p>".$row['description']."</p>
            <a href='course.php?id=".$row['id']."' class='btn'>View Course</a>
          </div>";
}
?>
</div>

<?php if($_SESSION['plan']=="free"): ?>
<div style="text-align:center;">
    <a href="payment.php" class="btn">Upgrade to Premium</a>
</div>
<?php endif; ?>

<div class="footer">
    © 2026 CodeAcademy
</div>