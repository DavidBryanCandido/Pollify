<?php
session_start();

// Ensure the user is logged in and has a student role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';

// Ensure the database connection is initialized
if (!$conn) {
    die("Database connection not initialized.");
}

// Fetch election ID from POST parameters (ensure it's valid)
$election_id = isset($_POST['election_id']) ? $_POST['election_id'] : '';
if (empty($election_id)) {
    $_SESSION['error_message'] = 'Invalid election ID.';
    header('Location: student_all_elections.php');
    exit();
}

// Check if the election is ongoing
$sql_check_election = "SELECT status FROM elections WHERE id = ?";
$stmt = $conn->prepare($sql_check_election);
$stmt->bind_param("s", $election_id);
$stmt->execute();
$result = $stmt->get_result();
$election = $result->fetch_assoc();

if (!$election || $election['status'] !== 'ongoing') {
    $_SESSION['error_message'] = 'This election is not ongoing or does not exist.';
    header('Location: student_all_elections.php');
    exit();
}

// Check if the user has already voted in this election
$user_id = $_SESSION['user_id'];
$sql_check_vote = "SELECT * FROM votes WHERE election_id = ? AND user_id = ?";
$stmt = $conn->prepare($sql_check_vote);
$stmt->bind_param("ss", $election_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error_message'] = 'You have already voted in this election.';
    header('Location: student_all_elections.php');
    exit();
}

// Process submitted votes
$votes = [];
foreach ($_POST as $key => $candidate_id) {
    if (strpos($key, 'position_') === 0) {
        $position_id = str_replace('position_', '', $key);
        $votes[] = [
            'position_id' => $position_id,
            'candidate_id' => $candidate_id
        ];
    }
}

// Validate that all positions have been voted for
if (empty($votes)) {
    $_SESSION['error_message'] = 'You must vote for all positions.';
    header("Location: student_view_election.php?id=$election_id");
    exit();
}

// Insert votes into the database
$sql_insert_vote = "INSERT INTO votes (id, election_id, user_id, candidate_id, position_id) VALUES (UUID(), ?, ?, ?, ?)";
$stmt = $conn->prepare($sql_insert_vote);

if (!$stmt) {
    die("Statement preparation failed: " . $conn->error);
}

foreach ($votes as $vote) {
    $stmt->bind_param("ssss", $election_id, $user_id, $vote['candidate_id'], $vote['position_id']);
    if (!$stmt->execute()) {
        $_SESSION['error_message'] = 'An error occurred while submitting your vote.';
        header("Location: student_view_election.php?id=$election_id");
        exit();
    }
}

// If all votes are successfully recorded
$_SESSION['success_message'] = 'Your votes have been successfully submitted.';
header('Location: student_all_elections.php');
exit();
