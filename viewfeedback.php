<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit();
}

// Fetch all feedback with user info
$sql = "SELECT f.id, u.name, u.profile_img, f.feedback_text, f.rating, f.created_at 
        FROM feedback f
        JOIN users u ON f.user_id = u.id
        ORDER BY f.created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Feedback | Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="css/viewfeedback.css">
</head>
<body>
<main class="main-content">
    <h1><i class="fas fa-star"style="color:yellow;" ></i> User Feedback</h1>
    <p>All user-submitted feedback, including ratings and messages.</p>

    <div class="feedback-table-container">
        <table class="feedback-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Profile</th>
                    <th>Feedback</th>
                    <th>Rating</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): 
                $count = 1;
                while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <img src="<?= $row['profile_img'] ?: 'images/default-profile.png' ?>" alt="Profile" class="profile-pic">
                    </td>
                    <td><?= htmlspecialchars($row['feedback_text']) ?></td>
                    <td>
                        <?php for($i=1;$i<=5;$i++): ?>
                            <i class="fas fa-star <?= $i <= $row['rating'] ? 'filled' : '' ?>"></i>
                        <?php endfor; ?>
                    </td>
                    <td><?= date("d M Y, H:i", strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No feedback yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="back-btn-container">
        <a href="admindashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</main>
</body>
</html>
