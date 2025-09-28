<?php
require_once("../config/db.php");
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Show success/error messages from session
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// Handle add teacher form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name  = trim($_POST["last_name"]);
    $phone      = trim($_POST["phone"]);
    $email      = trim($_POST["email"]);
    $subject    = trim($_POST["subject"]);

    $sql = "INSERT INTO teachers (first_name, last_name, phone, email, subject) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $first_name, $last_name, $phone, $email, $subject);

    if ($stmt->execute()) {
        $_SESSION["message"] = "✅ Teacher added successfully!";
        header("Location: teachers.php"); // Prevent resubmission on refresh
        exit();
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all teachers
$result = $conn->query("SELECT * FROM teachers ORDER BY created_at DESC");

// Include header
include("../includes/header.php");
?>

<h2>Manage Teachers</h2>

<?php if (!empty($message)): ?>
    <p class="message"><?php echo $message; ?></p>
<?php endif; ?>

<!-- Add Teacher Form -->
<section class="form-section">
    <h3>Add Teacher</h3>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="subject" placeholder="Subject">
        <button type="submit">➕ Add Teacher</button>
    </form>
</section>

<hr>

<!-- Teacher List -->
<section class="table-section">
    <h3>All Teachers</h3>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Subject</th>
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
                <td><?php echo htmlspecialchars($row["subject"]); ?></td>
                <td><?php echo $row["created_at"]; ?></td>
                <td>
                    <a href="edit_teacher.php?id=<?php echo $row['id']; ?>">✏ Edit</a> | 
                    <a href="delete_teacher.php?id=<?php echo $row['id']; ?>" class="delete-link">🗑 Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No teachers found.</p>
    <?php endif; ?>
</section>

<p><a href="dashboard.php">⬅ Back to Dashboard</a></p>

<?php include("../includes/footer.php"); ?>
