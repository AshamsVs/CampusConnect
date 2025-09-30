<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Optional: Check if user exists before deleting (for safety)
    $check = $conn->prepare("SELECT * FROM users WHERE id = ? AND role != 'admin'");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Safe to delete
        $delete = $conn->prepare("DELETE FROM users WHERE id = ?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            header("Location: viewusers.php?delete=success");
            exit();
        } else {
            header("Location: viewusers.php?delete=error");
            exit();
        }
    } else {
        header("Location: viewusers.php?delete=notfound");
        exit();
    }
} else {
    header("Location: viewusers.php");
    exit();
}
?>
