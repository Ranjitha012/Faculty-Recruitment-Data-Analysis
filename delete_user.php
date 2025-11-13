<?php
include 'db.php'; // Make sure this connects to your DB

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']); // Sanitize input to avoid SQL injection

    // Prepare and execute the delete statement
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // Redirect after successful deletion
        header("Location: admin.php?msg=User+deleted+successfully");
        exit();
    } else {
        echo "Error deleting user: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error: User ID not provided.";
}
$conn->close();
?>
