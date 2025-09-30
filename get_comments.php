<?php
require_once 'db_connect.php';
header('Content-Type: application/json');

$article_id = isset($_GET['article_id']) ? (int)$_GET['article_id'] : 0;

if ($article_id <= 0) {
    echo json_encode(['error' => 'Invalid article ID']);
    exit();
}

$stmt = $conn->prepare("
  SELECT c.comment, c.created_at, u.name, u.profile_img, u.is_verified
  FROM article_comments AS c
  JOIN users AS u ON c.user_id = u.id
  WHERE c.article_id = ?
  ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = [
        'comment'      => $row['comment'],
        'created_at'   => $row['created_at'],
        'name'         => $row['name'],
        'profile_img'  => $row['profile_img'],
        'is_verified'  => (bool)$row['is_verified']
    ];
}

echo json_encode($comments);

$stmt->close();
$conn->close();
?>
