<?php
session_start();
include 'db.php';

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$sql = "SELECT s.username, s.uid, s.contact, s.image, s.semester_id, s.faculty_id, f.faculty_name 
        FROM student s 
        JOIN faculty f ON s.faculty_id = f.faculty_id 
        WHERE s.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

// Fetch teachers assigned to the student's faculty and semester
$sql = "SELECT t.name, t.image, t.contact FROM teacher_assignment ta 
        JOIN teacher t ON ta.teacher_id = t.teacher_id
        WHERE ta.faculty_id = ? AND ta.semester_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $student['faculty_id'], $student['semester_id']);
$stmt->execute();
$result = $stmt->get_result();
$teachers = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="sstyles.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h2>Student Portal</h2>
        </div>
        <div class="nav-links">
            <a href="student_panel.php" class="active" data-page="profile">
                <i class="fas fa-user"></i> Profile
            </a>
        </div>
        <a href="logout_student.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </aside>

    <main>
        <div class="page active" id="profile-page">
            <div class="header">
                <h1>Student Profile</h1>
            </div>
            <div class="profile-container">
                <div class="profile-info">
                    <img src="uploads/<?php echo htmlspecialchars($student['image']); ?>" alt="Student Profile" class="profile-image">
                    <div class="info-details">
                        <h2><?php echo htmlspecialchars($student['username']); ?></h2>
                        <p><i class="fas fa-phone"></i> Contact: <?php echo htmlspecialchars($student['contact']); ?></p>
                        <p><i class="fas fa-id-card"></i> Uid: <?php echo htmlspecialchars($student['uid']); ?></p>
                        <p><i class="fas fa-university"></i> Faculty: <?php echo htmlspecialchars($student['faculty_name']); ?></p>
                        <p><i class="fas fa-graduation-cap"></i> Semester: <?php echo htmlspecialchars($student['semester_id']); ?></p>
                    </div>
                </div>
            </div>
            
            <h2>Assigned Teachers</h2>
            <div class="teacher-container">
                <?php foreach ($teachers as $teacher) { ?>
                    <div class="teacher-card">
                        <img src="uploads/<?php echo htmlspecialchars($teacher['image']); ?>" alt="Teacher Image" class="teacher-image">
                        <h3><?php echo htmlspecialchars($teacher['name']); ?></h3>
                        <p><i class="fas fa-phone"></i> Contact: <?php echo htmlspecialchars($teacher['contact']); ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>

    <style>
        .teacher-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .teacher-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            width: auto;
            text-align: center;
        }

        .teacher-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
        }
    </style>
</body>
</html>
