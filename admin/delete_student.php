<?php
require_once("../config/db.php");
session_start();

// Redirect if not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get student ID from URL
if (!isset($_GET["id"])) {
    header("Location: students.php");
    exit();
}

$student_id = intval($_GET["id"]);

// Delete student
$sql = "DELETE FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);

if ($stmt->execute()) {
    $_SESSION["message"] = "✅ Student deleted successfully!";
} else {
    $_SESSION["message"] = "❌ Error deleting student: " . $stmt->error;
}

$stmt->close();

// Redirect back to students page
header("Location: students.php");
exit();
