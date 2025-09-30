<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];
$feedback = $_POST['feedback'] ?? '';
$rating = $_POST['rating'] ?? 0;

if($feedback != '' && $rating != 0){
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, feedback_text, rating, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("isi", $user['id'], $feedback, $rating);
    if($stmt->execute()){
        $_SESSION['feedback_status'] = 'success';
    } else {
        $_SESSION['feedback_status'] = 'error';
    }
} else {
    $_SESSION['feedback_status'] = 'error';
}

header("Location: feedback.php");
exit();
