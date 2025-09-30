<?php
/*  Session / DB */
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
$user = $_SESSION['user'];

/* Basic validation */
$articleId = (int)($_POST['article_id'] ?? 0);
$title     = trim($_POST['title']   ?? '');
$content   = trim($_POST['content'] ?? '');
$tags      = strtolower(trim($_POST['tags'] ?? ''));

if (!$articleId || $title === '' || $content === '') {
    $_SESSION['flash'] = 'Please fill in all required fields.';
    header("Location: editarticle.php?id=$articleId");
    exit();
}

/* Fetch article & ownership check*/
$stmt = $conn->prepare("SELECT image FROM articles WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $articleId, $user['id']);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$article) {
    $_SESSION['flash'] = 'Article not found or access denied.';
    header("Location: myarticles.php");
    exit();
}

/* Handle optional new image*/
$newImagePath = $article['image'];   
$uploadDir    = 'uploads/articles/';

if (!empty($_FILES['article_image']['name'])) {
    $file = $_FILES['article_image'];

    // accept only images
    if ($file['error'] === 0 && str_starts_with($file['type'], 'image/')) {
        $ext       = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName  = uniqid('art_', true) . '.' . $ext;
        $target    = $uploadDir . $fileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $newImagePath = $target;

            // remove old image (optional)
            if ($article['image'] && file_exists($article['image'])) {
                @unlink($article['image']);
            }
        }
    }
}

/* Update article (no updated_at column) */
$sql = "UPDATE articles
           SET title = ?, content = ?, tags = ?, image = ?
         WHERE id = ? AND user_id = ?";
$st  = $conn->prepare($sql);
$st->bind_param(
    "ssssii",
    $title,
    $content,
    $tags,
    $newImagePath,
    $articleId,
    $user['id']
);
$st->execute();
$st->close();

/*Flash & redirect */
$_SESSION['flash'] = 'Article updated successfully.';
header("Location: myarticles.php");
exit();
