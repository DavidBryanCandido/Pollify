<?php
// Start session to access user session variables
session_start();

require_once '../includes/db_connection.php'; // Include your database connection script

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch input data
    $party_leader_name = $_SESSION['name'] ?? null;
    $party_name = trim($_POST['party_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $mission = trim($_POST['mission'] ?? '');
    $vision = trim($_POST['vision'] ?? '');
    $election_id = trim($_POST['election_id'] ?? '');
    $created_by = $_SESSION['user_id'] ?? null; // Assuming 'user_id' is stored in session upon login

    // Validate inputs
    if (empty($party_leader_name) || empty($party_name) || empty($description) || empty($created_by)) {
        $_SESSION['error_message'] = "All fields are required.";
        header('Location: student_party_request.php'); // Redirect back to form
        exit;
    }

    try {
        // Connect to the database
        $db = new Database();
        $conn = $db->connect();

        // Check if party name already exists
        $stmt = $conn->prepare("SELECT id FROM partylist WHERE party_name = ?");
        $stmt->bind_param('s', $party_name);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['error_message'] = "The party name '$party_name' is already taken. Please choose a different name.";
            header('Location: student_party_request.php');
            exit;
        }

        $stmt->close();

        // Insert new party into the database
        $stmt = $conn->prepare("
INSERT INTO partylist (id, election_id, party_leader_name, party_name, description, mission, vision, created_by, created_at)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, NOW())
");
        $stmt->bind_param('sssssss', $election_id, $party_leader_name, $party_name, $description, $mission, $vision, $created_by);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Party created successfully!";

            // Fetch the UUID of the newly created party
            $stmt = $conn->prepare("SELECT id FROM partylist WHERE party_name = ? AND created_by = ?");
            $stmt->bind_param('ss', $party_name, $created_by);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $party = $result->fetch_assoc();
                $_SESSION['party_id'] = $party['id'];
                // echo "Debug: Retrieved party_id=" . ($_SESSION['party_id'] ?? 'Not set');
            } else {
                $_SESSION['error_message'] = "Failed to retrieve the newly created party ID.";
            }
        } else {
            $_SESSION['error_message'] = "Failed to create party. Please try again.";
        }


        // Close the statement and connection
        $stmt->close();
        $db->disconnect();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "An error occurred: " . $e->getMessage();
        header('Location: student_party_request.php');
    }
    exit;
} else {
    // Redirect if accessed directly without POST
    header('Location: student_party_request.php');
    exit;
}
