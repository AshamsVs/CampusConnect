<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $comment_id = intval($_GET['id']); // Always sanitize inputs

    // Optional: Check if comment exists first
    $check_sql = "SELECT id FROM article_comments WHERE id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("i", $comment_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Now delete it
        $delete_sql = "DELETE FROM article_comments WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $comment_id);

        if ($delete_stmt->execute()) {
            header("Location: manage_cmts.php?status=deleted");
        } else {
            echo "Error deleting comment.";
        }

        $delete_stmt->close();
    } else {
        echo "Comment not found.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>
