<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['error' => 'Not logged in']);
    http_response_code(401);
    exit();
}

require_once 'db_connect.php';

$user_id    = $_SESSION['user']['id'];
$article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;
$comment    = trim($_POST['comment'] ?? '');

if ($article_id <= 0 || empty($comment)) {
    echo json_encode(['error' => 'Invalid input']);
    http_response_code(400);
    exit();
}

// Insert comment
$stmt = $conn->prepare(
    "INSERT INTO article_comments (article_id, user_id, comment)
     VALUES (?, ?, ?)"
);
$stmt->bind_param("iis", $article_id, $user_id, $comment);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    $comment_id = $stmt->insert_id;

    // Get the new comment with user info (including is_verified)
    $detail = $conn->prepare(
        "SELECT ac.id,
                ac.comment,
                ac.created_at,
                u.name AS commenter_name,
                u.is_verified,
                COALESCE(u.profile_img, 'https://i.pravatar.cc/80') AS profile_img
         FROM article_comments ac
         JOIN users u ON ac.user_id = u.id
         WHERE ac.id = ?"
    );
    $detail->bind_param("i", $comment_id);
    $detail->execute();
    $commentData = $detail->get_result()->fetch_assoc();

    // Convert is_verified to boolean
    $commentData['is_verified'] = !empty($commentData['is_verified']);

    echo json_encode(['success' => true, 'comment' => $commentData]);
} else {
    echo json_encode(['error' => 'Failed to add comment']);
}

$stmt->close();
$conn->close();
?>
