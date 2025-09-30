<?php
include 'db_connect.php';

$sql = "SELECT article_comments.*, users.name AS user_name, articles.title AS article_title FROM article_comments
        JOIN users ON article_comments.user_id = users.id
        JOIN articles ON article_comments.article_id = articles.id
        ORDER BY article_comments.created_at DESC";


$result = $conn->query($sql);
?>
<?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
  <div class="toast success-toast" id="toastMsg">🗑️ Comment deleted successfully!</div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Comments</title>
  <link rel="stylesheet" href="css/manage_cmt.css">
</head>
<body>
  <div class="container">
     <a href="admindashboard.php" class="btn-back">← Back to Dashboard</a>
    <h1>Manage Comments</h1>
   

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Article Title</th>
          <th>User</th>
          <th>Comment</th>
          <th>Posted At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id']; ?></td>
              <td><?= htmlspecialchars($row['article_title']); ?></td>
              <td><?php echo htmlspecialchars($row["user_name"]); ?></td>
              <td><?= nl2br(htmlspecialchars($row['comment'])); ?></td>
              <td><?= $row['created_at']; ?></td>
              <td>
                <a class="delete-btn" href="delete-comment.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this comment?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6">No comments found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <script>
  setTimeout(() => {
    const toast = document.getElementById("toastMsg");
    if (toast) toast.remove();
  }, 5500); // After animation finishes
</script>

</body>
</html>
