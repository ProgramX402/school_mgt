<?php
require_once("../config/db.php");
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET["id"] ?? null;
$message = "";

if (!$id) {
    header("Location: teachers.php");
    exit();
}

// Fetch teacher
$sql = "SELECT * FROM teachers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
$stmt->close();

if (!$teacher) {
    die("Teacher not found.");
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name  = trim($_POST["last_name"]);
    $phone      = trim($_POST["phone"]);
    $email      = trim($_POST["email"]);
    $subject    = trim($_POST["subject"]);

    $sql = "UPDATE teachers SET first_name=?, last_name=?, phone=?, email=?, subject=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $first_name, $last_name, $phone, $email, $subject, $id);

    if ($stmt->execute()) {
        $message = "✅ Teacher updated successfully!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
</head>
<body>
    <h2>Edit Teacher</h2>
    <p style="color: green;"><?php echo $message; ?></p>
    <form method="POST" action="">
        <input type="text" name="first_name" value="<?php echo $teacher['first_name']; ?>" required><br><br>
        <input type="text" name="last_name" value="<?php echo $teacher['last_name']; ?>" required><br><br>
        <input type="text" name="phone" value="<?php echo $teacher['phone']; ?>"><br><br>
        <input type="email" name="email" value="<?php echo $teacher['email']; ?>"><br><br>
        <input type="text" name="subject" value="<?php echo $teacher['subject']; ?>"><br><br>
        <button type="submit">Update Teacher</button>
    </form>
    <p><a href="teachers.php">⬅ Back to Teachers</a></p>
</body>
</html>
