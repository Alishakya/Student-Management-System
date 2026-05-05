<?php
session_start();
include 'db.php';

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher details
$sql = "SELECT name, tid, contact, image FROM teacher WHERE teacher_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="tstyles.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h2>TeacherPanel</h2>
        </div>
        <div class="nav-links">
            <a href="teacher_panel.php" class="active" data-page="profile">
                <i class="fas fa-user"></i> Profile
            </a>
            <a href="assign_classes.php" data-page="assign-classes">
                <i class="fas fa-graduation-cap"></i> Assign Classes
            </a>
        </div>
        <a href="logout_teacher.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </aside>

    <main>
        <!-- Profile Page -->
        <div class="page active" id="profile-page">
            <div class="header">
                <h1>Teacher Profile</h1>
            </div>
            <div class="profile-container">
                <div class="profile-info">
                    <img src="uploads/<?php echo htmlspecialchars($teacher['image']); ?>" alt="Teacher Profile" class="profile-image">
                    <div class="info-details">
                        <h2><?php echo htmlspecialchars($teacher['name']); ?></h2>
                        <p><i class="fas fa-phone"></i> Contact: <?php echo htmlspecialchars($teacher['contact']); ?></p>
                        <p><i class="fas fa-id-card"></i> Tid: <?php echo htmlspecialchars($teacher['tid']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>