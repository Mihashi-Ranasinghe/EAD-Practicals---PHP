<?php
require_once "config.php";

$MY_NAME = "Mihashi";

function clean($v) {
    $v = trim((string)$v);
    return ($v === '') ? null : $v;
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $studentID    = clean($_POST["studentID"] ?? "");
    $firstName    = clean($_POST["firstName"] ?? "");
    $lastName     = clean($_POST["lastName"] ?? "");
    $birthDate    = clean($_POST["birthDate"] ?? "");
    $email        = clean($_POST["email"] ?? "");
    $city         = clean($_POST["city"] ?? "");
    $courseName   = clean($_POST["courseName"] ?? "");
    $enrolledYear = clean($_POST["enrolledYear"] ?? "");
    $createdBy    = $MY_NAME;

    // Basic validation
    if (!$studentID) $errors[] = "Student ID is required.";
    if (!$firstName) $errors[] = "First Name is required.";
    if (!$lastName)  $errors[] = "Last Name is required.";

    if (empty($errors)) {

        // ✅ Correct duplicate check (ONLY studentID)
        $check = $conn->prepare("SELECT 1 FROM student WHERE studentID = ? LIMIT 1");

        if (!$check) {
            $errors[] = "Database error: " . $conn->error;
        } else {
            $check->bind_param("s", $studentID);
            $check->execute();
            $check->store_result();   // more reliable than get_result()
            $exists = $check->num_rows > 0;
            $check->close();

            if ($exists) {
                $errors[] = "This Student ID already exists.";
            }
        }
    }

    // Insert if no errors
    if (empty($errors)) {

        $stmt = $conn->prepare(
            "INSERT INTO student
            (studentID, firstName, lastName, birthDate, email, city, courseName, enrolledYear, createdBy)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            $errors[] = "Database error: " . $conn->error;
        } else {

            $yearInt = ($enrolledYear === null) ? null : (int)$enrolledYear;

            $stmt->bind_param(
                "sssssssss",
                $studentID,
                $firstName,
                $lastName,
                $birthDate,
                $email,
                $city,
                $courseName,
                $yearInt,
                $createdBy
            );

            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Insert failed: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <div class="card">

        <h1>Add New Student</h1>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $er): ?>
                        <li><?= e($er) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Student ID *</label>
            <input type="text" name="studentID" value="<?= e($_POST['studentID'] ?? '') ?>" required>

            <label>First Name *</label>
            <input type="text" name="firstName" value="<?= e($_POST['firstName'] ?? '') ?>" required>

            <label>Last Name *</label>
            <input type="text" name="lastName" value="<?= e($_POST['lastName'] ?? '') ?>" required>

            <label>Birth Date</label>
            <input type="date" name="birthDate" value="<?= e($_POST['birthDate'] ?? '') ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">

            <label>City</label>
            <input type="text" name="city" value="<?= e($_POST['city'] ?? '') ?>">

            <label>Course Name</label>
            <input type="text" name="courseName" value="<?= e($_POST['courseName'] ?? '') ?>">

            <label>Enrolled Year</label>
            <input type="number" name="enrolledYear" value="<?= e($_POST['enrolledYear'] ?? '') ?>">

            <div class="button-group">
                <button type="submit" class="btn-primary">Save Student</button>
                <a href="index.php" class="btn-secondary">Back</a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>