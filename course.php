<?php
require_once "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$lesson_id = isset($_GET['lesson']) ? intval($_GET['lesson']) : 0;

/* Get Course */
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

/* Get All Lessons for this course */
$stmt = $conn->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY id ASC");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$allLessonsResult = $stmt->get_result();
$allLessons = [];
while($row = $allLessonsResult->fetch_assoc()){
    $allLessons[] = $row;
}

/* Open first lesson if none selected */
if($lesson_id == 0 && count($allLessons) > 0){
    $lesson_id = $allLessons[0]['id'];
}

/* Find current lesson index */
$currentIndex = 0;
foreach($allLessons as $index => $lesson){
    if($lesson['id'] == $lesson_id){
        $currentIndex = $index;
        break;
    }
}

$currentLesson = $allLessons[$currentIndex] ?? null;

/* AUTO MARK COMPLETED */
if($currentLesson){
    $stmt = $conn->prepare("SELECT id FROM progress WHERE user = ? AND lesson_id = ?");
    $stmt->bind_param("si", $user, $currentLesson['id']);
    $stmt->execute();
    if($stmt->get_result()->num_rows == 0){
        $stmt = $conn->prepare("INSERT INTO progress (user, course_id, lesson_id) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $user, $course_id, $currentLesson['id']);
        $stmt->execute();
    }
}

/* Calculate Progress */
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM lessons WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$totalLessons = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as done FROM progress WHERE user = ? AND course_id = ?");
$stmt->bind_param("si", $user, $course_id);
$stmt->execute();
$completedLessons = $stmt->get_result()->fetch_assoc()['done'];

$progressPercent = ($totalLessons > 0) ? round(($completedLessons / $totalLessons) * 100) : 0;

/* Previous & Next */
$prevLesson = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
$nextLesson = ($currentIndex < count($allLessons)-1) ? $allLessons[$currentIndex + 1] : null;
?>

<!DOCTYPE html>
<html>
<head>
    <title><?=$course['title']?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2><?=$course['title']?></h2>
    <div>
        <a href="dashboard.php">← Back to Courses</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="course-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3><?=$course['title']?> Topics</h3>

        <?php
        $sectionNumber = 1;

        $stmt = $conn->prepare("SELECT * FROM sections WHERE course_id = ? ORDER BY id ASC");
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $sectionsResult = $stmt->get_result();

        while($section = $sectionsResult->fetch_assoc()){

            echo "<div style='padding:10px 15px; font-weight:bold; background:#e9ecef; border-bottom:1px solid #ddd;'>
                    $sectionNumber. ".$section['section_title']."
                  </div>";

            $stmt = $conn->prepare("SELECT * FROM lessons WHERE course_id = ? AND section_id = ? ORDER BY id ASC");
            $stmt->bind_param("ii", $course_id, $section['id']);
            $stmt->execute();
            $lessonsResult = $stmt->get_result();

            $lessonNumber = 1;

            while($lesson = $lessonsResult->fetch_assoc()){

                $active = ($lesson['id'] == $lesson_id) ? "active" : "";

                /* Check if completed */
                $stmt = $conn->prepare("SELECT id FROM progress WHERE user = ? AND lesson_id = ?");
                $stmt->bind_param("si", $user, $lesson['id']);
                $stmt->execute();
                $completedCheck = $stmt->get_result();

                $checkMark = ($completedCheck->num_rows > 0) ? "✔ " : "";

                echo "<a class='$active'
                        href='course.php?id=$course_id&lesson=".$lesson['id']."'
                        style='padding-left:30px;'>
                        $checkMark $sectionNumber.$lessonNumber ".$lesson['title']."
                      </a>";

                $lessonNumber++;
            }

            $sectionNumber++;
        }
        ?>
    </div>

    <!-- CONTENT -->
    <div class="content-area">

        <?php if($currentLesson): ?>

            <!-- PROGRESS BAR -->
            <div class="progress-container">
                <div class="progress-bg">
                    <div class="progress-fill" style="width:<?=$progressPercent?>%;"></div>
                </div>
                <p style="margin-top:8px; font-size:0.875rem; color:var(--text-muted);">
                    Progress: <?=$progressPercent?>% Completed
                </p>
            </div>

            <h2><?=$currentLesson['title']?></h2>

            <?php
            if($currentLesson['is_premium'] == 1 && $_SESSION['plan']=="free"){
                echo "<div class='lock-card'>
                        <h3>🔒 Premium Lesson</h3>
                        <p>This topic is available only for Premium members.</p>
                        <a href='payment.php' class='btn'>Upgrade Now</a>
                      </div>";
            } else {
                $parts = explode("Example:", $currentLesson['content']);
                echo "<p>" . nl2br(trim($parts[0])) . "</p>";
                if (isset($parts[1])) {
                    echo "<h3>Example:</h3>";
                    echo "<pre>" . htmlspecialchars(trim($parts[1])) . "</pre>";
                }
            }
            ?>

            <!-- Navigation -->
            <div style="margin-top:40px; display:flex; justify-content:space-between;">

                <?php if($prevLesson): ?>
                    <a class="btn"
                       href="course.php?id=<?=$course_id?>&lesson=<?=$prevLesson['id']?>">
                       ← Previous
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>

                <?php if($nextLesson): ?>
                    <a class="btn"
                       href="course.php?id=<?=$course_id?>&lesson=<?=$nextLesson['id']?>">
                       Next →
                    </a>
                <?php endif; ?>

            </div>

        <?php else: ?>
            <p>No lessons available.</p>
        <?php endif; ?>

    </div>

</div>

<div class="footer">
    © 2026 CodeAcademy | Subscription Based Learning Platform
</div>

</body>
</html>