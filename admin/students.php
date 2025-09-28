<?php
require_once("../config/db.php");
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Show success/error messages from session (e.g. after delete/edit)
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// Handle add student form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name  = trim($_POST["last_name"]);
    $phone      = trim($_POST["phone"]);
    $email      = trim($_POST["email"]);

    $sql = "INSERT INTO students (first_name, last_name, phone, email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $first_name, $last_name, $phone, $email);

    if ($stmt->execute()) {
        $_SESSION["message"] = "✅ Student added successfully!";
        header("Location: students.php"); // Prevent form resubmission on refresh
        exit();
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all students
$result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");

// Include header
include("../includes/header.php");
?>

<h2>Manage Students</h2>

<?php if (!empty($message)): ?>
    <p class="message"><?php echo $message; ?></p>
<?php endif; ?>

<!-- Add Student Form -->
<section class="form-section">
    <h3>Add Student</h3>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="email" name="email" placeholder="Email">
        <button type="submit">➕ Add Student</button>
    </form>
</section>

<hr>

<!-- Student List -->
<section class="table-section">
    <h3>All Students</h3>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["first_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["last_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td><?php echo $row["created_at"]; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>">✏ Edit</a> | 
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="delete-link">🗑 Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No students found.</p>
    <?php endif; ?>
</section>

<p><a href="dashboard.php">⬅ Back to Dashboard</a></p>

<?php include("../includes/footer.php"); ?>
