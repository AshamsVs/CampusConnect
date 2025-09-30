<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_connect.php';

// Ensure only POST requests are processed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

// Trim inputs to avoid accidental spaces
$uprn     = trim($_POST["uprn"] ?? '');
$password = trim($_POST["password"] ?? '');
$role     = trim($_POST["role"] ?? '');

// Validate required fields
if (empty($uprn) || empty($password) || empty($role)) {
    echo "<script>alert('Please fill in all fields.'); window.location.href='login.html';</script>";
    exit();
}

// Prepare and execute SQL statement securely
$stmt = $conn->prepare("SELECT * FROM users WHERE UPRN = ? AND role = ? LIMIT 1");
$stmt->bind_param("ss", $uprn, $role);
$stmt->execute();
$result = $stmt->get_result();

// Check if a matching user was found
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verify hashed password
    if (password_verify($password, $user['password'])) {

        // Set session data
        $_SESSION['user'] = [
            'id'          => $user['id'],
            'UPRN'        => $user['UPRN'],
            'name'        => $user['name'],
            'email'       => $user['email'],
            'role'        => $user['role'],
            'phone'       => $user['phone'],
            'college'     => $user['college'],
            'location'    => $user['location'],
            'profile_img' => $user['profile_img'],
            'is_verified' => $user['is_verified']
        ];

        header("Location: home.php");
        exit();

    } else {
        echo "<script>alert('Incorrect password.'); window.location.href='login.html';</script>";
        exit();
    }
} else {
    echo "<script>alert('User not found. Check UPRN or role.'); window.location.href='login.html';</script>";
    exit();
}
?>
