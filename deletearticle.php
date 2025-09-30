<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];
$articleId = intval($_GET['id'] ?? 0);

if (!$articleId) {
    $_SESSION['flash'] = "Invalid request.";
    header("Location: myarticles.php");
    exit();
}

// 1. Check ownership and get image path
$stmt = $conn->prepare("SELECT image FROM articles WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $articleId, $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();
$stmt->close();

if (!$article) {
    $_SESSION['flash'] = "Article not found or access denied.";
    header("Location: myarticles.php");
    exit();
}

// 2. Delete article
$stmt = $conn->prepare("DELETE FROM articles WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $articleId, $user['id']);
$stmt->execute();
$stmt->close();

// 3. Delete image from server (optional)
if ($article['image'] && file_exists($article['image'])) {
    @unlink($article['image']);
}

// 4. Redirect back with flash message
$_SESSION['flash'] = "Article deleted successfully.";
header("Location: myarticles.php");
exit();
