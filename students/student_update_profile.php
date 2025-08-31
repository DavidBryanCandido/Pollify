<?php
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $first_name = $_POST['firstname'];
    $last_name = $_POST['lastname'];
    $email = $_POST['email'];
    $program = $_POST['program'];
    $year_level = $_POST['year_level'];
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $photo_url = null;

    // Check if passwords match
    if (!empty($new_password) && $new_password !== $confirm_password) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header("Location: student_profile.php");
        exit();
    }

    // Handle file upload
    if (isset($_FILES['profilePhoto']) && $_FILES['profilePhoto']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png'];
        $file_type = mime_content_type($_FILES['profilePhoto']['tmp_name']);
        $max_size = 2 * 1024 * 1024; // 2MB

        if (in_array($file_type, $allowed_types) && $_FILES['profilePhoto']['size'] <= $max_size) {
            $upload_dir = '../includes/profile_photos/';
            $ext = pathinfo($_FILES['profilePhoto']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('profile_', true) . '.' . $ext;
            $temp_file = $upload_dir . 'temp_' . $filename;
            $final_file = $upload_dir . $filename;

            // Move the uploaded file to a temp location
            if (move_uploaded_file($_FILES['profilePhoto']['tmp_name'], $temp_file)) {
                // Crop and resize to square
                if (cropAndResizeToSquare($temp_file, $final_file, 300)) {
                    $photo_url = $final_file;
                    // Remove the temp file
                    unlink($temp_file);
                } else {
                    // If cropping fails, use the original (not recommended)
                    $photo_url = $temp_file;
                }
            }
        } else {
            $_SESSION['error_message'] = "Invalid file type or size.";
            header("Location: student_profile.php");
            exit();
        }
    }

    // Update the user's data
    $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, program = ?, year_level = ?";
    $params = [$first_name, $last_name, $email, $program, $year_level];

    // Add photo URL if provided
    if ($photo_url) {
        $sql .= ", photo_url = ?";
        $params[] = $photo_url;
    }

    // Add password update if provided
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql .= ", hashed_password = ?";
        $params[] = $hashed_password;
    }

    $sql .= " WHERE id = ?";
    $params[] = $user_id;

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat("s", count($params)), ...$params);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Profile updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating profile. Please try again.";
    }

    header("Location: student_profile.php");
    exit();
}

function cropAndResizeToSquare($srcPath, $destPath, $size = 300) {
    $imgInfo = getimagesize($srcPath);
    $width = $imgInfo[0];
    $height = $imgInfo[1];
    $mime = $imgInfo['mime'];

    // Create image resource from file
    switch ($mime) {
        case 'image/jpeg':
            $srcImg = imagecreatefromjpeg($srcPath);
            break;
        case 'image/png':
            $srcImg = imagecreatefrompng($srcPath);
            break;
        case 'image/gif':
            $srcImg = imagecreatefromgif($srcPath);
            break;
        default:
            return false;
    }

    // Calculate crop size and position
    $min = min($width, $height);
    $srcX = ($width - $min) / 2;
    $srcY = ($height - $min) / 2;

    // Create a new true color image
    $destImg = imagecreatetruecolor($size, $size);

    // For PNG/GIF, preserve transparency
    if ($mime == 'image/png' || $mime == 'image/gif') {
        imagecolortransparent($destImg, imagecolorallocatealpha($destImg, 0, 0, 0, 127));
        imagealphablending($destImg, false);
        imagesavealpha($destImg, true);
    }

    // Crop and resize
    imagecopyresampled($destImg, $srcImg, 0, 0, $srcX, $srcY, $size, $size, $min, $min);

    // Save the image
    switch ($mime) {
        case 'image/jpeg':
            imagejpeg($destImg, $destPath, 90);
            break;
        case 'image/png':
            imagepng($destImg, $destPath);
            break;
        case 'image/gif':
            imagegif($destImg, $destPath);
            break;
    }

    imagedestroy($srcImg);
    imagedestroy($destImg);

    return true;
}
