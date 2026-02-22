<?php
require_once "config.php";
$MY_NAME = "Mihashi";
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Get student ID
$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "") {
    die("Invalid student ID.");
}

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM student WHERE studentID = ? AND createdBy = ? LIMIT 1");
$stmt->bind_param("ss", $id, $MY_NAME);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    die("Student not found or no permission.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Edit Student</h1>
        <form method="post" action="update.php">
            <input type="hidden" name="oldStudentID" value="<?= e($student['studentID']) ?>">
            
            <label>Student ID</label>
            <input type="text" name="studentID" value="<?= e($student['studentID']) ?>" required>
            
            <label>First Name</label>
            <input type="text" name="firstName" value="<?= e($student['firstName']) ?>" required>
            
            <label>Last Name</label>
            <input type="text" name="lastName" value="<?= e($student['lastName']) ?>" required>
            
            <label>Birth Date</label>
            <input type="date" name="birthDate" value="<?= e($student['birthDate']) ?>">
            
            <label>Email</label>
            <input type="email" name="email" value="<?= e($student['email']) ?>">
            
            <label>City</label>
            <input type="text" name="city" value="<?= e($student['city']) ?>">
            
            <label>Course</label>
            <input type="text" name="courseName" value="<?= e($student['courseName']) ?>">
            
            <label>Enrolled Year</label>
            <input type="number" name="enrolledYear" value="<?= e($student['enrolledYear']) ?>">
            
            <div class="button-group">
                <button type="submit" class="btn-primary">Update</button>
                <a href="index.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>