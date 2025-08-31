<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../admin/auth/admin_login.php');
    exit();
}

require_once '../includes/db_connection.php';
$db = new Database();

// Function to get the correct photo URL
function getPhotoUrl($photo_url) {
    if (empty($photo_url)) {
        return '../includes/img/default_user_profile.png';
    }
    
    // Check if the photo exists in students/uploads
    if (file_exists('../students/' . $photo_url)) {
        return '../students/' . $photo_url;
    }
    
    // Check if the photo exists in includes/profile_photos
    if (file_exists('../includes/profile_photos/' . $photo_url)) {
        return '../includes/profile_photos/' . $photo_url;
    }
    
    // If photo not found in either location, return default
    return '../includes/img/default_user_profile.png';
}

try {
    $conn = $db->connect();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Initialize search query
$searchQuery = trim($_GET['search'] ?? '');

// Pagination setup
$studentsPerPage = 20;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $studentsPerPage;

// Set search param for both queries
$searchParam = '%' . $searchQuery . '%';

// Count total students for pagination
$countQuery = "SELECT COUNT(*) FROM users WHERE role = 'student' AND 
    (student_id LIKE ? OR email LIKE ? OR first_name LIKE ? OR last_name LIKE ?)";
$countStmt = $conn->prepare($countQuery);
$countStmt->bind_param('ssss', $searchParam, $searchParam, $searchParam, $searchParam);
$countStmt->execute();
$countStmt->bind_result($totalStudents);
$countStmt->fetch();
$countStmt->close();
$totalPages = ceil($totalStudents / $studentsPerPage);

// Prepare the query with filtering and pagination
$query = "SELECT id, photo_url, student_id, email, first_name, last_name, program, year_level, status 
          FROM users 
          WHERE role = 'student' AND 
                (student_id LIKE ? OR 
                 email LIKE ? OR 
                 first_name LIKE ? OR 
                 last_name LIKE ?)
          ORDER BY student_id ASC
          LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ssssii', $searchParam, $searchParam, $searchParam, $searchParam, $studentsPerPage, $offset);

$stmt->execute();
$result = $stmt->get_result();

// Fetch all rows
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollify | Manage Students</title>
    <link rel="stylesheet" href="../includes/css/admin_styles.css">
    <script>
        function updateStatus(userId, newStatus) {
            fetch('admin_update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id: userId,
                        status: newStatus
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status updated successfully!');
                    } else {
                        alert('Error updating status: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>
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

    <div class="admin_manage_students_container">
        <div class="admin_manage_students_header_con">
            <h1 class="registered_h1_text">Manage Students</h1>
            <form action="" method="get" class="search_form">
                <input
                    type="text"
                    name="search"
                    placeholder="Search students..."
                    value="<?php echo htmlspecialchars($searchQuery); ?>"
                    class="search_input">
                <button type="submit" class="search_btn">Search</button>
            </form>
        </div>
        <div class="admin_manage_students_main_con">
            <table class="paleBlueRows">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><img src="<?php echo htmlspecialchars(getPhotoUrl($student['photo_url'])); ?>" alt="Profile" style="width:50px;height:50px;"></td>
                                <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['program']); ?></td>
                                <td><?php echo htmlspecialchars($student['year_level']); ?></td>
                                <td class="styled-select">
                                    <select onchange="updateStatus('<?php echo htmlspecialchars($student['id']); ?>', this.value)">

                                        <option value="active" <?php echo $student['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $student['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No students found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?search=<?php echo urlencode($searchQuery); ?>&page=<?php echo $page-1; ?>">&laquo; Prev</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?search=<?php echo urlencode($searchQuery); ?>&page=<?php echo $i; ?>"<?php if ($i == $page) echo ' class="active"'; ?>><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?search=<?php echo urlencode($searchQuery); ?>&page=<?php echo $page+1; ?>">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>