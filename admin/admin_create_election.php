<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}

require_once '../includes/db_connection.php';
$db = new Database();

try {
    $conn = $db->connect();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'] . ' ' . $_POST['start_time'];
    $end_date = $_POST['end_date'] . ' ' . $_POST['end_time'];
    $status = "scheduled"; // Default status
    $created_by = $_SESSION['user_id']; // Assuming 'user_id' is stored in session

    // Validate input
    if (strtotime($start_date) >= strtotime($end_date)) {
        $error = "Start date and time must be earlier than end date and time.";
    } else {
        try {
            // Insert into the database using a prepared statement
            $stmt = $conn->prepare("INSERT INTO elections (title, description, start_date, end_date, status, created_by, created_at) 
                                    VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssssss", $title, $description, $start_date, $end_date, $status, $created_by);

            if ($stmt->execute()) {
                // Redirect after successful creation
                header('Location: admin_dashboard.php');
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error = "An error occurred: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollify | Create New Election</title>
    <link rel="stylesheet" href="../includes/css/admin_styles.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div class="left_nav_con">
                <a href="admin_dashboard.php" class="back_text"><img src="../includes/img/left_arrow_white.png" alt="">Back</a>
                <h1 class="dashboard-title">Pollify</h1>
            </div>
            <div style="display: flex; align-items: center;">
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../admin/auth/admin_logout.php" class="logout-link">
                    <img src="../includes/img/logout.png" alt="->"> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="new_election_container">
        <h1 class="page-title">Create Election</h1>
        <?php if (!empty($error)): ?>
            <p class="error-message2"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="title" class="form-label">Title</label>
                <input type="text" id="title" name="title" required class="form-input t_d">
            </div>
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" required class="form-input t_d" rows="4"></textarea>
            </div>
            <div class="form-group">
                <div class="form-grid">
                    <div>
                        <label for="start_datetime" class="form-label">Start Date & Time</label>
                        <div class="datetime-wrapper">
                            <div class="callendar-icon-container">
                                <span class="calendar-icon">📅</span>
                            </div>
                            <input type="date" id="start_date" name="start_date" class="form-input">
                            <input type="time" id="start_time" name="start_time" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="end_datetime" class="form-label">End Date & Time</label>
                        <div class="datetime-wrapper">
                            <div class="callendar-icon-container">
                                <span class="calendar-icon">📅</span>
                            </div>
                            <input type="date" id="end_date" name="end_date" class="form-input">
                            <input type="time" id="end_time" name="end_time" class="form-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn-primary">Create Election</button>
            </div>
        </form>
    </div>


</body>

</html>