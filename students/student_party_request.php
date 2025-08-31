<?php
session_start();

// Check if user is logged in and is student
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

$user_id = $_SESSION['user_id'];

// Retrieve the party dynamically based on user
$sqlCheckParty = "SELECT id AS party_id, party_name, description, status, is_finalized, election_id 
                  FROM partylist 
                  WHERE created_by = ?";
$stmt = $conn->prepare($sqlCheckParty);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$partyExists = $result->num_rows > 0;
$partyData = $partyExists ? $result->fetch_assoc() : null;
// Add this after retrieving $partyData
$party_id = $partyData['party_id'] ?? null; // Set party_id from the query
$is_finalized = $partyData['is_finalized'] ?? 0;

// Debugging helper
// if ($partyExists) {
//     echo "Party ID: " . htmlspecialchars($party_id) . "<br>";
// } else {
//     echo "No party found for this user.<br>";
// }

// Fetch requested party members if a party exists
$requested_party_members = [];
if ($partyExists && $party_id) {
    $sqlFetchRequests = "
        SELECT pr.*, u.first_name, u.last_name, u.program, p.position_name
        FROM party_requests pr
        INNER JOIN users u ON pr.requested_member_id = u.id
        INNER JOIN positions p ON pr.position_id = p.id
        WHERE pr.party_id = ?
        ORDER BY pr.created_at DESC
    ";
    $stmt = $conn->prepare($sqlFetchRequests);
    $stmt->bind_param("s", $party_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $requested_party_members = $result->fetch_all(MYSQLI_ASSOC);

    // Debugging helper
    // echo "Number of requested members: " . count($requested_party_members) . "<br>";
}
// Fetch the logged-in user's program from the database
$user_id = $_SESSION['user_id']; // Assuming the user ID is stored in the session
$sqlFetchUserProgram = "SELECT program FROM users WHERE id = ?";
$stmt = $conn->prepare($sqlFetchUserProgram);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$stmt->close();

$userProgram = !empty($userData['program']) ? $userData['program'] : 'N/A';

// Fetch party positions
$sqlFetchPositions = "SELECT id AS position_id, position_name FROM positions ORDER BY rank ASC";
$stmt = $conn->prepare($sqlFetchPositions);
$stmt->execute();
$positions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Automatically assign the logged-in user as President if they are the party creator
if ($partyExists) {
    $isPresidentAssigned = false;
    foreach ($requested_party_members as $member) {
        if ($member['position_name'] === 'President' && $member['requested_member_id'] === $user_id) {
            $isPresidentAssigned = true;
            break;
        }
    }

    if (!$isPresidentAssigned) {
        // Fetch the 'President' position_id from the database
        $sqlFetchPresidentPosition = "SELECT id FROM positions WHERE position_name = 'President' LIMIT 1";
        $stmt = $conn->prepare($sqlFetchPresidentPosition);
        $stmt->execute();
        $positionData = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($positionData) {
            $presidentPositionId = $positionData['id'];

            // Set the requested_member_id as the current user's ID
            $requested_member_id = $user_id;

            // Insert the logged-in user as President into the party_requests table
            $sqlInsertPresident = "
            INSERT INTO party_requests (party_id, requester_id, requested_member_id, status, created_at, position_id)
            VALUES (?, ?, ?, 'accepted', NOW(), ?)
            ";
            $stmt = $conn->prepare($sqlInsertPresident);
            $stmt->bind_param("ssss", $party_id, $user_id, $requested_member_id, $presidentPositionId);

            // Execute the statement
            if ($stmt->execute()) {
                // echo "President assigned successfully.<br>";

                // Update the user's partylist_id in the users table
                $sqlUpdateUserPartyId = "UPDATE users SET partylist_id = ? WHERE id = ?";
                $stmtUpdate = $conn->prepare($sqlUpdateUserPartyId);
                $stmtUpdate->bind_param("ss", $party_id, $user_id);
                $stmtUpdate->execute();
                $stmtUpdate->close();
            } else {
                echo "Error assigning President: " . $stmt->error . "<br>";
            }
            $stmt->close();

            // Add the user to the local `$requested_party_members` array
            $requested_party_members[] = [
                'first_name' => $_SESSION['name'], // Assuming the session holds the name
                'last_name' => '',
                'program' => $userProgram,
                'position_name' => 'President',
                'status' => 'accepted',
                'requested_member_id' => $requested_member_id,
            ];
        }
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Party Request | Pollify</title>
    <link rel="stylesheet" href="../includes/css/student_dashboard_style.css">
</head>

<body>
    <?php
    // Ensure the session ID exists
    if (!isset($_SESSION['user_id'])) {
        die("Session ID is not set. Please log in again.");
    }

    // Fetch user's profile picture URL from the database
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT photo_url FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id); // UUID is a string
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';
    ?>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div class="back_text_con">
                <a href="student_dashboard.php" class="back_text">
                    <img src="../includes/img/left_arrow_white.png" alt="">
                    Back
                </a>
                <h1 class="dashboard-title">Pollify Dashboard</h1>
            </div>
            <div style="display: flex; align-items: center;">
                <div class="profile_con">
                    <a href="student_profile.php">
                        <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="" class="profile_img">
                    </a>
                </div>
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../students/auth/student_logout.php" class="logout-link">
                    <img src="../includes/img/logout.png" alt="->"> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="party_request_container">
        <div class="party_out_grid">
            <div class="party_grid">
                <!-- Show "Create Party" if no party exists -->
                <?php if (!$partyExists): ?>
                    <div class="party_column create_party_column" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 300px; background: #f8fafc; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                        <div style="font-size: 48px; color: #a0aec0; margin-bottom: 16px;">
                            <svg width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="24" cy="24" r="22" stroke="#a0aec0" stroke-width="2" fill="#e2e8f0"/><path d="M16 28c0-2.21 3.58-4 8-4s8 1.79 8 4" stroke="#a0aec0" stroke-width="2" stroke-linecap="round"/><circle cx="24" cy="20" r="4" stroke="#a0aec0" stroke-width="2"/></svg>
                        </div>
                        <p style="font-size: 1.2rem; color: #4a5568; margin-bottom: 8px; text-align: center;">No party to recruit members for</p>
                        <span style="font-size: 0.98rem; color: #64748b; text-align: center;">Use the form on the right to create your party.</span>
                    </div>
                <?php else: ?>
                    <!-- Show "Send Requests" if party exists -->
                    <div class="party_column request_con">
                        <h2 class="party_h2_text">Send Requests</h2>
                        <p class="party_p_text">Send requests to members to join your party.</p>
                        <form action="search_students.php" method="post">
                            <div class="input-wrapper">
                                <input type="text" class="search" name="search_term" placeholder="Student Name or Student ID" required>
                                <button type="submit" class="search_btn_icon">
                                    <img src="../includes/img/search_white.png" alt="Search Icon" class="input-icon">
                                </button>
                            </div>
                        </form>
                        <!-- Send Member Request Form -->
                        <form action="send_member_request.php" method="post">
                            <?php
                            // Fetch positions from the database
                            $sqlFetchPositions = "SELECT id, position_name FROM positions ORDER BY rank ASC";
                            $stmt = $conn->prepare($sqlFetchPositions);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $positions = $result->fetch_all(MYSQLI_ASSOC);
                            $stmt->close();

                            // Create an array of assigned positions
                            $assignedPositions = array_map(function ($member) {
                                return $member['position_name'];
                            }, $requested_party_members);

                            // Fetch requested members for this party
                            $sqlFetchRequestedMembers = "SELECT requested_member_id FROM party_requests WHERE party_id = ? AND status IN ('pending', 'accepted')";
                            $stmt = $conn->prepare($sqlFetchRequestedMembers);
                            $stmt->bind_param("s", $partyData['party_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $requestedMemberIds = array_column($result->fetch_all(MYSQLI_ASSOC), 'requested_member_id');
                            $stmt->close();
                            ?>

                            <select name="position_name" class="position_name_select" required>
                                <option value="" class="party_name_option" disabled selected>- - Select Member Position - -</option>
                                <?php foreach ($positions as $position): ?>
                                    <option
                                        value="<?= htmlspecialchars($position['id']) ?>"
                                        class="party_name_option"
                                        <?= in_array($position['position_name'], $assignedPositions) ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars($position['position_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>


                            <div class="party_requested_user_con">
                                <?php if (!empty($_SESSION['search_results'])): ?>
                                    <?php foreach ($_SESSION['search_results'] as $student): ?>
                                        <div class="inner_party_con">
                                            <img class="party_requested_user" src="../includes/img/default_user_profile.png" alt="Profile">
                                            <div class="search_result_user" style="width:100%; display: flex;flex-direction: row;justify-content: space-between;">
                                                <div class="span_con new_span_con">
                                                    <span class="party_span"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></span>
                                                    <span class="party_span course"><?= htmlspecialchars($student['course']) ?></span>
                                                    <input type="hidden" name="party_id" value="<?= htmlspecialchars($partyData['party_id']) ?>">
                                                </div>
                                                <button
                                                    type="submit"
                                                    name="requested_member_id"
                                                    value="<?= htmlspecialchars($student['id']) ?>"
                                                    class="party_request_btn"
                                                    <?= in_array($student['id'], $requestedMemberIds) ? 'disabled' : '' ?>>
                                                    <?= in_array($student['id'], $requestedMemberIds) ? 'Request Sent' : 'Send Request' ?>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p>No results found. Try a different search term.</p>
                                <?php endif; ?>
                            </div>
                        </form>

                        <?php unset($_SESSION['search_results']); // Clear session results 
                        ?>

                    </div>
                <?php endif; ?>

                <!-- Show 'Finalize Party' if a party exists -->
                <?php if ($partyExists): ?>
                    <div class="party_column finalize">
                        <?php
                        // Assume $partyData['election_id'] contains the election_id of the party.
                        $electionTitle = null;

                        try {
                            // Fetch the election title from the database
                            $stmt = $conn->prepare("SELECT title FROM elections WHERE id = ?");
                            $stmt->bind_param('s', $partyData['election_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                $election = $result->fetch_assoc();
                                $electionTitle = $election['title'];
                            }
                            $stmt->close();
                        } catch (Exception $e) {
                            error_log("Failed to fetch election title: " . $e->getMessage());
                        }
                        ?>

                        <h2 class="party_h2_text">Finalize Party</h2>
                        <p class="party_p_text">Finalize and submit your full party for approval</p>
                        <!-- Display the election title -->
                        <h2 style="margin-top:1rem; text-align:center; max-width:500px;text-overflow: ellipsis;white-space: nowrap; overflow: hidden;"><?php echo htmlspecialchars($electionTitle ?? 'Unknown Election'); ?></h2>
                        <h1 class="party_name_h1"><?php echo htmlspecialchars($partyData['party_name']); ?></h1>
                        <form action="finalize_party.php" method="post" id="finalizePartyForm">
                            <div class="party_member_finalize">
                                <?php foreach ($positions as $position): ?>
                                    <?php
                                    // Find the member assigned to this position
                                    $assignedMember = null;
                                    foreach ($requested_party_members as $member) {
                                        if ($member['position_name'] === $position['position_name']) {
                                            $assignedMember = $member;
                                            break;
                                        }
                                    }
                                    ?>
                                    <?php
                                    if (isset($_SESSION['success_message'])) {
                                        echo "<p class='success'>" . htmlspecialchars($_SESSION['success_message']) . "</p>";
                                        unset($_SESSION['success_message']);
                                    }
                                    if (isset($_SESSION['error_message'])) {
                                        echo "<p class='error'>" . htmlspecialchars($_SESSION['error_message']) . "</p>";
                                        unset($_SESSION['error_message']);
                                    }
                                    ?>

                                    <div class="inner_party_con member_finalize">
                                        <img class="party_requested_user" src="../includes/img/default_user_profile.png" alt="Profile">
                                        <div class="span_con">
                                            <span class="party_span">
                                                <?= $assignedMember
                                                    ? htmlspecialchars($assignedMember['first_name'] . ' ' . $assignedMember['last_name'])
                                                    : 'No member assigned'; ?>
                                            </span>
                                            <span class="party_span">
                                                <span class="party_span position_name_text">
                                                    <span class="span_text_bold">Position: </span> <?= htmlspecialchars($position['position_name']) ?>
                                                </span>
                                            </span>
                                            <div class="span_span">
                                                <span class="span_text_bold">Program: </span>
                                                <?= $assignedMember && !empty($assignedMember['program'])
                                                    ? htmlspecialchars($assignedMember['program'])
                                                    : 'N/A'; ?>
                                                <span class="party_span span_status">
                                                    <span class="span_text_bold">Status:</span>
                                                    <?= $assignedMember ? htmlspecialchars($assignedMember['status']) : 'Unassigned'; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <button type="submit" id="submitButton" class="create_party_btn" disabled>Submit</button>
                            </div>
                            <input type="hidden" name="party_id" value="<?= htmlspecialchars($partyData['party_id']) ?>">
                        </form>

                    </div>


                <?php else: ?>
                    <!-- Show 'Create Party' if no party exists -->
                    <div class="party_column create_party_column">
                        <h2>Create Party</h2>
                        <p class="party_p_text">Create a new party to start adding members.</p>
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="success-message">
                                <?= $_SESSION['success_message']; ?>
                            </div>
                            <?php unset($_SESSION['success_message']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error_message'])): ?>
                            <div class="error-message">
                                <?= $_SESSION['error_message']; ?>
                            </div>
                            <?php unset($_SESSION['error_message']); ?>
                        <?php endif; ?>


                        <form action="student_create_party.php" method="post">
                            <!-- Display the error message if it exists -->
                            <?php if (isset($_SESSION['error_message'])): ?>
                                <div id="error-message" style="margin-bottom: 1rem; color: red; font-size: 14px; font-style: italic;">
                                    <?php echo $_SESSION['error_message']; ?>
                                </div>
                                <?php unset($_SESSION['error_message']); ?>
                            <?php endif; ?>
                            <!-- Display the success message if it exists -->
                            <?php if (isset($_SESSION['success_message'])): ?>
                                <div id="success-message" style="margin-bottom: 1rem; color: green; font-size: 14px; font-style: italic;">
                                    <?php echo $_SESSION['success_message']; ?>
                                </div>
                                <?php unset($_SESSION['success_message']); ?>
                            <?php endif; ?>

                            <div class="create_party_details">
                                <label for="party_leader_name">Party Leader Name</label>
                                <input class="create_party_input" type="text" id="party_leader_name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" disabled>
                                <input type="hidden" name="party_leader_name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>">
                            </div>
                            <div class="create_party_details">
                                <label for="election_id">Select Election</label>
                                <select class="create_party_input" id="election_id" name="election_id" required>
                                    <option value="" disabled selected>Select an election</option>
                                    <?php
                                    // Fetch all elections from the database
                                    require_once '../includes/db_connection.php';
                                    try {
                                        $db = new Database();
                                        $conn = $db->connect();
                                        $stmt = $conn->prepare("SELECT id, title FROM elections WHERE status IN ('scheduled', 'ongoing')");
                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . htmlspecialchars($row['id']) . "'>"
                                                    . htmlspecialchars($row['title']) . "</option>";
                                            }
                                        } else {
                                            echo "<option value='' disabled>No available elections</option>";
                                        }
                                        $stmt->close();
                                        $db->disconnect();
                                    } catch (Exception $e) {
                                        echo "<option value='' disabled>Error fetching elections</option>";
                                    }
                                    ?>
                                </select>

                            </div>
                            <div class="create_party_details">
                                <label for="party_name">Party Name</label>
                                <input class="create_party_input" type="text" id="party_name" name="party_name" required>
                            </div>

                            <!-- Mission -->
                            <div class="create_party_details">
                                <label for="mission">Mission</label>
                                <textarea class="create_party_input vission_mission_text_area" id="mission" name="mission" required></textarea>
                            </div>

                            <!-- Vision -->
                            <div class="create_party_details ">
                                <label for="vision">Vision</label>
                                <textarea class="create_party_input vission_mission_text_area" id="vision" name="vision" required></textarea>
                            </div>

                            <div class="create_party_details ">
                                <label for="description">Description</label>
                                <textarea class="create_party_input  create_party_textarea" id="description" name="description" required></textarea>
                            </div>

                            <button type="submit" class="create_party_btn">Create Party</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const submitButton = document.getElementById('submitButton');
        const statusSpans = document.querySelectorAll('.span_status');

        const isFinalized = <?php echo json_encode($is_finalized); ?>;
        const checkStatus = () => {
            let allAccepted = true;
            statusSpans.forEach(span => {
                const statusText = span.textContent.trim().toLowerCase();
                if (!statusText.includes('accepted')) {
                    allAccepted = false;
                }
            });

            // Disable button if party is finalized or not all members are accepted
            submitButton.disabled = isFinalized || !allAccepted;
        };

        // Call this function on page load and after any updates
        window.onload = checkStatus;

    });
</script>

</html>