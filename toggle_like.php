<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once 'db_connect.php';

$user_id = $_SESSION['user']['id'];
$article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;

if ($article_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid article ID']);
    exit();
}

// Check if like exists
$stmt = $conn->prepare("SELECT id FROM article_likes WHERE article_id = ? AND user_id = ?");
$stmt->bind_param("ii", $article_id, $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Unlike
    $stmt->close();
    $del_stmt = $conn->prepare("DELETE FROM article_likes WHERE article_id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $article_id, $user_id);
    $del_stmt->execute();
    $del_stmt->close();
    $liked = false;
} else {
    // Like
    $stmt->close();
    $ins_stmt = $conn->prepare("INSERT INTO article_likes (article_id, user_id) VALUES (?, ?)");
    $ins_stmt->bind_param("ii", $article_id, $user_id);
    $ins_stmt->execute();
    $ins_stmt->close();
    $liked = true;
}

// Updated count
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM article_likes WHERE article_id = ?");
$count_stmt->bind_param("i", $article_id);
$count_stmt->execute();
$count_stmt->bind_result($like_count);
$count_stmt->fetch();
$count_stmt->close();

echo json_encode([
    'liked' => $liked,
    'like_count' => $like_count
]);
?>
