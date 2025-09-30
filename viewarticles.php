<?php
include 'db_connect.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Secure delete with prepared statement
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Redirect with status
    header("Location: viewarticles.php?status=deleted");
    exit;
}

$result = $conn->query("SELECT * FROM articles");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Articles - Admin</title>
  <link rel="stylesheet" href="css/viewarticles.css">
</head>
<body>
  <div class="container">
    <h2>All Articles</h2>
    <a class="back-btn" href="admindashboard.php">← Back to Dashboard</a>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
  <div class="toast success-toast" id="toastMsg">🗑️ Article deleted successfully!</div>
<?php endif; ?>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>User ID</th>
          <th>Title</th>
          <th>Content</th>
          <th>Tags</th>
          <th>Image</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars(substr($row['content'], 0, 60)) ?>...</td>
            <td><?= htmlspecialchars($row['tags']) ?></td>
            <td><?= htmlspecialchars($row['image']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
              <a class="delete-btn" href="viewarticles.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this article?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <script>
  setTimeout(() => {
    const toast = document.getElementById("toastMsg");
    if (toast) toast.remove();
  }, 5500); // Remove after fade-out
</script>

</body>

</html>
