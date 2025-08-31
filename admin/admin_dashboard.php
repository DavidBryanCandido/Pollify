<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../admin/auth/admin_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

try {
    $database = new Database();
    $conn = $database->connect();

    // Get total number of students
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'student'");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $total_students = mysqli_fetch_assoc($result)['total'];

    // Get total number of active elections
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM elections WHERE status IN ('scheduled', 'ongoing')");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $active_elections_count = mysqli_fetch_assoc($result)['total'];

    // Get total number of candidates
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM candidates");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $total_candidates = mysqli_fetch_assoc($result)['total'];


    // Fetch active elections
    $stmt = mysqli_prepare($conn, "SELECT id, title, description, start_date, end_date, status FROM elections WHERE status IN ('scheduled', 'ongoing')");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $active_elections = mysqli_fetch_all($result, MYSQLI_ASSOC);
    // Debug the output
    // echo '<pre>';
    // print_r($active_elections);
    // echo '</pre>';

    // Fetch completed elections
    $stmt = mysqli_prepare($conn, "SELECT id, title, description, start_date, end_date, status FROM elections WHERE status = 'completed'");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $completed_elections = mysqli_fetch_all($result, MYSQLI_ASSOC);


    function displayNotification($messageType, $bgColor, $textColor, $borderColor)
    {
        echo "<div id='notification' style='background-color: $bgColor; color: $textColor; padding: 10px; border: 1px solid $borderColor; margin-bottom: 15px; border-radius: 5px; transition: opacity 0.5s;'>
            $messageType
        </div>";

        echo "<script>
            setTimeout(function() {
                const notification = document.getElementById('notification');
                if (notification) {
                    notification.style.opacity = '0'; // Fade out
                    setTimeout(() => notification.remove(), 500); // Remove after fade out
                }
            }, 3000); // Disappear after 3 seconds

            // Remove the 'message' parameter from the URL without refreshing the page
            if (history.replaceState) {
                const url = new URL(window.location);
                url.searchParams.delete('message');
                history.replaceState({}, document.title, url);
            }
        </script>";
    }
    date_default_timezone_set('Asia/Manila');
    $current_time = date('Y-m-d H:i:s'); // Get current time

    // Update 'ongoing' to 'completed' if the end date has passed
    $update_completed = "UPDATE elections SET status = 'completed' WHERE status = 'ongoing' AND end_date <= ?";
    $stmt = mysqli_prepare($conn, $update_completed);
    mysqli_stmt_bind_param($stmt, "s", $current_time);
    mysqli_stmt_execute($stmt);

    // Update 'scheduled' to 'ongoing' if the start date has passed but the end date has not
    $update_ongoing = "UPDATE elections SET status = 'ongoing' WHERE status = 'scheduled' AND start_date <= ? AND end_date > ?";
    $stmt = mysqli_prepare($conn, $update_ongoing);
    mysqli_stmt_bind_param($stmt, "ss", $current_time, $current_time);
    mysqli_stmt_execute($stmt);
    // echo $current_time; // To confirm the exact format of the current time

} catch (Exception $e) {
    $error = $e->getMessage();
}


// Close the connection at the end
if (isset($conn)) {
    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollify | Admin Dashboard</title>
    <link rel="stylesheet" href="../includes/css/admin_styles.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div>
                <h1 class="dashboard-title">Admin Dashboard</h1>
            </div>
            <div style="display: flex; align-items: center;">
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../admin/auth/admin_logout.php" class="logout-link">
                    <img src="../includes/img/logout.png" alt="->"> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="admin_main_container">

        <!-- Stats Grid -->
        <div class="stats-grid">

            <!-- Active Elections -->
            <div class="card">
                <div class="card-content">
                    <div class="card-flex">
                        <div class="icon-container green">
                            <img class="fas fa-users icon" src="../includes/img/vote2.png" alt="">
                        </div>
                        <div class="card-details">
                            <dl>
                                <dt class="card-title">Current Elections</dt>
                                <dd class="card-value"><?php echo $active_elections_count; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Candidates -->
            <div class="card">
                <div class="card-content">
                    <div class="card-flex">
                        <div class="icon-container purple">
                            <img class="fas fa-users icon" src="../includes/img/candidates.png" alt="">
                        </div>
                        <div class="card-details">
                            <dl>
                                <dt class="card-title">Total Candidates</dt>
                                <dd class="card-value"><?php echo $total_candidates; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Students -->
            <div class="card">
                <div class="card-content">
                    <div class="card-flex">
                        <div class="icon-container">
                            <img class="fas fa-users icon" src="../includes/img/users.png" alt="">
                        </div>
                        <div class="card-details">
                            <dl>
                                <dt class="card-title">Total Students</dt>
                                <dd class="card-value"><?php echo $total_students; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions-card">
            <div class="quick-actions-content">
                <h3 class="quick-actions-title">Quick Actions</h3>
                <div class="actions-grid">
                    <a href="admin_create_election.php" class="action-button green">
                        <img class="fas fa-plus action-icon" src="../includes/img/plus.png" alt="+">
                        Create New Election
                    </a>
                    <a href="admin_manage_party.php" class="action-button purple">
                        <img class="fas fa-plus action-icon" src="../includes/img/M_candidates.png" alt="+"> Manage Party
                    </a>
                    <a href="admin_manage_student.php" class="action-button blue">
                        <img class="fas fa-plus action-icon" src="../includes/img/student_icon.png" alt="+"> Manage Students
                    </a>
                </div>
            </div>
        </div>

        <!-- Elections Display -->
        <div class="election-display">


            <!-- Active Elections -->
            <div class="active-election-content">
                <h2>Current Elections</h2>
                <?php if (!empty($active_elections)): ?>
                    <?php if (isset($_GET['message']) && $_GET['context'] === 'scheduled'): ?>
                        <?php
                        $messageType = $_GET['message'] === 'success' ? 'Election scheduled successfully!' : 'No changes made or scheduling failed!';
                        $bgColor = $_GET['message'] === 'success' ? '#d4edda' : '#f8d7da';
                        $textColor = $_GET['message'] === 'success' ? '#155724' : '#721c24';
                        $borderColor = $_GET['message'] === 'success' ? '#c3e6cb' : '#f5c6cb';
                        displayNotification($messageType, $bgColor, $textColor, $borderColor);
                        ?>
                    <?php elseif (isset($_GET['message']) && $_GET['context'] === 'ongoing'): ?>
                        <?php
                        $messageType = $_GET['message'] === 'success' ? 'Election is now ongoing!' : 'No changes made or update failed!';
                        $bgColor = $_GET['message'] === 'success' ? '#d4edda' : '#f8d7da';
                        $textColor = $_GET['message'] === 'success' ? '#155724' : '#721c24';
                        $borderColor = $_GET['message'] === 'success' ? '#c3e6cb' : '#f5c6cb';
                        displayNotification($messageType, $bgColor, $textColor, $borderColor);
                        ?>
                    <?php endif; ?>


                    <ul class="election-list">
                        <?php foreach ($active_elections as $election): ?>
                            <li class="election-item">
                                <div class="election-details">
                                    <h3 class="election-title"><?php echo htmlspecialchars($election['title']); ?></h3>
                                    <p class="election-date-time">Start: <?php echo date('Y-m-d', strtotime($election['start_date'])); ?>
                                        <span class="time-divider" style="border-left: 1px solid #ccc; margin: 0 8px; padding-left: 8px;">
                                            <?php echo date('h:i A', strtotime($election['start_date'])); ?>
                                        </span>
                                    </p>
                                    <p class="election-date-time">End: <?php echo date('Y-m-d', strtotime($election['end_date'])); ?>
                                        <span class="time-divider" style="border-left: 1px solid #ccc; margin: 0 8px; padding-left: 8px;">
                                            <?php echo date('h:i A', strtotime($election['end_date'])); ?>
                                        </span>
                                    </p>

                                </div>
                                <!-- Edit and Manage Buttons -->
                                <div class="election-actions">
                                    <button
                                        class="btn-edit"
                                        onclick="openEditModal(
                                            '<?php echo $election['id']; ?>', 
                                            '<?php echo htmlspecialchars($election['title']); ?>', 
                                            '<?php echo htmlspecialchars($election['description']); ?>', 
                                            '<?php echo $election['start_date']; ?>', 
                                            '<?php echo $election['end_date']; ?>',
                                            '<?php echo $election['status']; ?>'
                                        )">
                                        Edit
                                    </button>

                                    <a href="admin_manage_result.php?id=<?php echo $election['id']; ?>" class="btn-manage">
                                        Manage Election
                                    </a>
                                </div>
                            </li>

                        <?php endforeach; ?>
                    </ul>

                <?php else: ?>
                    <p class="no-elections">No active elections found.</p>
                <?php endif; ?>
            </div>

            <!-- Completed Elections -->
            <div class="completed-election-content">
                <h2>Completed Elections</h2>
                <?php if (!empty($completed_elections)): ?>
                    <?php if (isset($_GET['message']) && $_GET['context'] === 'completed'): ?>
                        <?php
                        $messageType = $_GET['message'] === 'success' ? 'Election updated successfully!' : 'No changes made or update failed!';
                        $bgColor = $_GET['message'] === 'success' ? '#d4edda' : '#f8d7da';
                        $textColor = $_GET['message'] === 'success' ? '#155724' : '#721c24';
                        $borderColor = $_GET['message'] === 'success' ? '#c3e6cb' : '#f5c6cb';
                        displayNotification($messageType, $bgColor, $textColor, $borderColor);
                        ?>
                    <?php endif; ?>
                    <ul class="election-list">
                        <?php foreach ($completed_elections as $election): ?>
                            <li class="election-item">
                                <div class="election-details">
                                    <h3 class="election-title"><?php echo htmlspecialchars($election['title']); ?></h3>
                                    <p class="election-date-time">Start: <?php echo date('Y-m-d', strtotime($election['start_date'])); ?>
                                        <span class="time-divider" style="border-left: 1px solid #ccc; margin: 0 8px; padding-left: 8px;">
                                            <?php echo date('h:i A', strtotime($election['start_date'])); ?>
                                        </span>
                                    </p>
                                    <p class="election-date-time">End: <?php echo date('Y-m-d', strtotime($election['end_date'])); ?>
                                        <span class="time-divider" style="border-left: 1px solid #ccc; margin: 0 8px; padding-left: 8px;">
                                            <?php echo date('h:i A', strtotime($election['end_date'])); ?>
                                        </span>
                                    </p>

                                </div>
                                <!-- Edit and Manage Buttons -->
                                <div class="election-actions">
                                    <button
                                        class="btn-edit"
                                        onclick="openEditModal(
                                            '<?php echo $election['id']; ?>', 
                                            '<?php echo htmlspecialchars($election['title']); ?>', 
                                            '<?php echo htmlspecialchars($election['description']); ?>', 
                                            '<?php echo $election['start_date']; ?>', 
                                            '<?php echo $election['end_date']; ?>',
                                            '<?php echo $election['status']; ?>'
                                        )">
                                        Edit
                                    </button>

                                    <a href="admin_manage_result.php?id=<?php echo $election['id']; ?>" class="btn-manage">
                                        Manage Election
                                    </a>
                                </div>
                            </li>

                        <?php endforeach; ?>
                    </ul>

                <?php else: ?>
                    <p class="no-elections">No completed elections found.</p>
                <?php endif; ?>
            </div>


        </div>


    </div>

    <!-- Modal for Editing Election -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Election</h2>
            <form id="editElectionForm" action="update_election.php" method="POST">
                <input type="hidden" id="election_id" name="id">
                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" required class="form-input t_d">
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description2" name="description2" required class="form-input t_d" rows="4"></textarea>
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
                <div class="save_and_status">
                    <div class="form-group-2">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input">
                            <option value="scheduled">Scheduled</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>


            </form>
        </div>
    </div>


</body>
<script>
    function openEditModal(id, title, description, startDate, endDate, status) {
        document.getElementById('election_id').value = id;
        document.getElementById('title').value = title;
        document.getElementById('description2').value = description;
        document.getElementById('start_date').value = startDate.split(' ')[0];
        document.getElementById('start_time').value = startDate.split(' ')[1] || '';
        document.getElementById('end_date').value = endDate.split(' ')[0];
        document.getElementById('end_time').value = endDate.split(' ')[1] || '';
        document.getElementById('status').value = status;

        document.getElementById('editModal').style.display = 'block';
    }


    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
</script>

</html>