<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$admin_username = $_SESSION["admin_username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($admin_username); ?> 🎉</h2>
    <p>You are logged in as an Admin.</p>

    <nav>
        <ul>
            <li><a href="students.php">Manage Students</a></li>
            <li><a href="teachers.php">Manage Teachers</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </nav>
</body>
</html>
