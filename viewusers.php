<?php
include 'db_connect.php';

$sql = "SELECT * FROM users WHERE role != 'admin'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Users | Admin Panel</title>
  <link rel="stylesheet" href="css/viewusers.css">
</head>
<body>
  <div class="container">
    <a href="admindashboard.php" class="back-btn">← Back to Dashboard</a>
    <h1>All Registered Users</h1>

    <?php if (isset($_GET['delete']) && $_GET['delete'] === 'success'): ?>
      <div class="delete-success-msg" id="deleteSuccess">
        ✅ User deleted successfully!
      </div>
    <?php endif; ?>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Profile</th>
          <th>Name</th>
          <th>UPRN</th>
          <th>Email</th>
          <th>Phone</th>
          <th>College</th>
          <th>Location</th>
          <th>Verified</th>
          <th>Theme</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><img src="<?= htmlspecialchars($row['profile_img']) ?>" alt="Profile" class="profile-img"></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['UPRN']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><?= htmlspecialchars($row['college']) ?></td>
              <td><?= htmlspecialchars($row['location']) ?></td>
              <td><?= $row['is_verified'] ? 'Yes' : 'No' ?></td>
              <td><?= htmlspecialchars($row['theme']) ?></td>
              <td><a href="delete-user.php?id=<?= $row['id'] ?>" class="delete-btn">Delete</a></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="11">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script>
    // Confirm delete
    document.addEventListener("DOMContentLoaded", () => {
      const deleteLinks = document.querySelectorAll(".delete-btn");
      deleteLinks.forEach(link => {
        link.addEventListener("click", e => {
          e.preventDefault();
          if (confirm("Are you sure you want to delete this user?")) {
            window.location.href = link.href;
          }
        });
      });

      // Hide success message after 5s
      const msg = document.getElementById('deleteSuccess');
      if (msg) {
        setTimeout(() => {
          msg.style.opacity = '0';
          setTimeout(() => msg.remove(), 1000);
        }, 5000);
      }
    });
  </script>
</body>
</html>
