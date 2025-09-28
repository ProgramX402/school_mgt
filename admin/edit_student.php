<?php
require_once("../config/db.php");
session_start();

// Redirect if not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Get student ID from URL
if (!isset($_GET["id"])) {
    header("Location: students.php");
    exit();
}
$student_id = intval($_GET["id"]);

// Fetch current student data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: students.php");
    exit();
}

$student = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name  = trim($_POST["last_name"]);
    $phone      = trim($_POST["phone"]);
    $email      = trim($_POST["email"]);

    $update_sql = "UPDATE students SET first_name=?, last_name=?, phone=?, email=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssi", $first_name, $last_name, $phone, $email, $student_id);

    if ($update_stmt->execute()) {
        $message = "✅ Student updated successfully!";
        // Refresh student data
        $student["first_name"] = $first_name;
        $student["last_name"]  = $last_name;
        $student["phone"]      = $phone;
        $student["email"]      = $email;
    } else {
        $message = "❌ Error: " . $update_stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Edit Student</h2>
    <p style="color: green;"><?php echo $message; ?></p>

    <form method="POST" action="">
        <label>First Name:</label><br>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>"><br><br>

        <button type="submit">Update Student</button>
    </form>

    <p><a href="students.php">⬅ Back to Students</a></p>
</body>
</html>
