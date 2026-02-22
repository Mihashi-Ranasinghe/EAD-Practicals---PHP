<?php
require_once "config.php";

$MY_NAME = "Mihashi";

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Default student (Mihashi)
$defaultID = "221009";
$firstName = "Anne";
$lastName  = "Mihashi";
$birthDate = "2002-11-18";
$email     = "mihashi@gmail.com";
$city      = "Negombo";
$course    = "Bsc.IT";
$year      = 2022;
$createdBy = $MY_NAME;

// Insert default student if none exist
$checkStmt = $conn->prepare("SELECT COUNT(*) AS total FROM student WHERE createdBy = ?");
$checkStmt->bind_param("s", $MY_NAME);
$checkStmt->execute();
$countRes = $checkStmt->get_result()->fetch_assoc();
$checkStmt->close();

if ((int)($countRes["total"] ?? 0) === 0) {
    $stmt = $conn->prepare("
        INSERT INTO student
        (studentID, firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssssis", $defaultID, $firstName, $lastName, $birthDate, $email, $city, $course, $year, $createdBy);
    $stmt->execute();
    $stmt->close();
}

// Fetch students
$sql = "SELECT studentID, firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy
        FROM student
        ORDER BY (createdBy = ?) DESC, CAST(studentID AS UNSIGNED) ASC, studentID ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $MY_NAME);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <div class="header-row">
            <h1>Student Management List</h1>
            <a href="add.php" class="btn-primary">Add Student</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Birth Date</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($row['studentID']) ?></td>
                            <td><?= e($row['firstName'] . ' ' . $row['lastName']) ?></td>
                            <td><?= e($row['birthDate']) ?></td>
                            <td><?= e($row['email']) ?></td>
                            <td><?= e($row['city']) ?></td>
                            <td><?= e($row['courseName']) ?></td>
                            <td><?= e($row['enrolledYear']) ?></td>
                            <td><?= e($row['createdBy']) ?></td>
                            <td class="action-buttons">
                                <?php if ($row['createdBy'] === $MY_NAME): ?>
                                    <a href="edit.php?id=<?= urlencode($row['studentID']) ?>" class="btn-edit">Edit</a>
                                    <a href="delete.php?id=<?= urlencode($row['studentID']) ?>"
                                       class="btn-delete"
                                       onclick="return confirm('Delete this student?');">
                                        Delete
                                    </a>
                                <?php else: ?>
                                    <span style="color:#999;font-style:italic;">No Permission</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="no-data">No students found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>