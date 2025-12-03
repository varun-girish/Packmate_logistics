<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($newPassword === $confirmPassword) {
        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Update the user's password in the database
        $sql = "UPDATE users SET password = ? WHERE name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $hashedPassword, $username);

        if ($stmt->execute()) {
            echo "Your password has been reset successfully. You can now <a href='login.php'>login</a> with your new password.";
        } else {
            echo "Error updating password. Please try again.";
        }

        $stmt->close();
    } else {
        echo "Passwords do not match. Please try again.";
    }
}

$conn->close();
?>
