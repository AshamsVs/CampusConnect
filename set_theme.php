<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo "Unauthorized";
    exit();
}

$theme = $_POST['theme'] ?? '';

if (!in_array($theme, ['light', 'dark'])) {
    http_response_code(400);
    echo "Invalid theme";
    exit();
}

$uprn = $_SESSION['user']['UPRN'];

$stmt = $conn->prepare("UPDATE users SET theme = ? WHERE UPRN = ?");
$stmt->bind_param("ss", $theme, $uprn);

if ($stmt->execute()) {
    $_SESSION['user']['theme'] = $theme; // update session too
    echo "Theme updated";
} else {
    http_response_code(500);
    echo "Database error";
}
?>
