<?php
session_start();
require_once 'db_connect.php';

/* ---------- 1. Guard: user must be logged in ---------- */
if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = "You must be logged in to upload.";
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user']['id'];

/* ---------- 2. Grab and validate form fields ---------- */
$title   = trim($_POST['title']   ?? '');
$content = trim($_POST['content'] ?? '');
$tagsRaw = trim($_POST['tags']    ?? '');

if ($title === '' || $content === '' || $tagsRaw === '') {
    $_SESSION['flash'] = "All fields (title, content, tags) are required.";
    header("Location: upload.php");
    exit();
}

/* ---------- 3. Normalise tags ----------
   - Split by whitespace / comma
   - Ensure each starts with '#'
   - Lower‑case for consistency            */
$rawList   = preg_split('/[,\s]+/', $tagsRaw, -1, PREG_SPLIT_NO_EMPTY);
$cleanList = [];

foreach ($rawList as $t) {
    $t = ltrim($t, '#');          // remove any existing #
    if ($t === '') continue;
    $cleanList[] = '#' . strtolower($t);
}
$tags = implode(' ', $cleanList); // final string "#bca #cms"

/* ---------- 4. Handle optional image upload ---------- */
$imagePath = '';
if (!empty($_FILES['image']['name'])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext       = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $fileName  = uniqid('img_', true) . '.' . $ext;
    $target    = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        /* store relative path for DB */
        $imagePath = 'uploads/' . $fileName;
    } else {
        $_SESSION['flash'] = "Image upload failed.";
        header("Location: upload.php");
        exit();
    }
}

/* ---------- 5. Insert article into DB ---------- */
$stmt = $conn->prepare("
    INSERT INTO articles (user_id, title, content, tags, image)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issss", $userId, $title, $content, $tags, $imagePath);

if ($stmt->execute()) {
    $_SESSION['flash'] = "Article uploaded successfully!";
    header("Location: home.php");
} else {
    $_SESSION['flash'] = "Something went wrong. Please try again.";
    header("Location: upload.php");
}

$stmt->close();
$conn->close();
?>
