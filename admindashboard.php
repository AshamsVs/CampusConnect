<?php
session_start();
require 'db_connect.php'; // connect to your database

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | CampusConnect</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/admindashboard.css">
</head>
<body>

  <!-- Flowing Gradient Background -->
  <div class="bg-animation"></div>

  <div class="dashboard-container">
    <!-- Sidebar -->
<aside class="sidebar">
  <h2><i class="fas fa-cogs"></i> Admin Panel</h2>
  <ul>
    <li><a href="viewusers.php"><i class="fas fa-users"></i> View Users</a></li>
    <li><a href="viewarticles.php"><i class="fas fa-newspaper"></i> View Articles</a></li>
    <li><a href="manage_cmts.php"><i class="fas fa-comments"></i> Manage Comments</a></li>
    <li><a href="viewfeedback.php" class="active"><i class="fas fa-star"></i> View Feedback</a></li>
    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</aside>


    <!-- Main Content -->
    <main class="main-content">
      <h1>Administrator Ashams</h1>
      <p>Your presence ensures everything stays in order. Monitor, manage, and maintain excellence.</p>

      <?php if(isset($_GET['view']) && $_GET['view'] === 'feedback'): ?>
        <h2>User Feedback</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Feedback</th>
              <th>Rating</th>
              <th>Submitted At</th>
            </tr>
          </thead>
          <tbody>
          <?php
            $sql = "SELECT f.id, u.name, f.feedback_text, f.rating, f.created_at 
                    FROM feedback f 
                    JOIN users u ON f.user_id = u.id
                    ORDER BY f.created_at DESC";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".htmlspecialchars($row['id'])."</td>";
                    echo "<td>".htmlspecialchars($row['name'])."</td>";
                    echo "<td>".htmlspecialchars($row['feedback_text'])."</td>";
                    echo "<td>".htmlspecialchars($row['rating'])."</td>";
                    echo "<td>".htmlspecialchars($row['created_at'])."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No feedback found.</td></tr>";
            }
          ?>
          </tbody>
        </table>
      <?php endif; ?>

    </main>
  </div>

</body>
</html>
