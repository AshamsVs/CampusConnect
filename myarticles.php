<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
$user = $_SESSION['user'];

require_once 'db_connect.php';

$stmt = $conn->prepare("SELECT * FROM articles WHERE user_id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$articles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Your Articles | CampusConnect</title>

  <!-- Styles -->
  <link rel="stylesheet" href="css/myarticles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>

  <!-- ─── HERO MINI ─── -->
  <section class="hero-mini">
  <h1><i class="fas fa-lightbulb"></i> Your Ideas, Your Impact</h1>
<p>All your published thoughts in one place — update, perfect, and inspire your campus community.</p>
    <a href="profile.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Profile</a>
  </section>

  <!-- ─── MAIN ARTICLE GRID ─── -->
  <section class="articles-grid">
    <?php if (empty($articles)): ?>
      <div class="no-articles">
        <p><i class="fas fa-folder-open"></i>No articles yet.</p>
        <a href="upload.php"><i class="fas fa-plus-circle"></i> Write Your First Article</a>
      </div>
    <?php else: foreach ($articles as $article): ?>
      <div class="card">
        <img src="<?= htmlspecialchars($article['image'] ?: 'assets/default-article.jpg') ?>" class="thumb" alt="Article Thumbnail" />
        <div class="card-body">
          <h3><?= htmlspecialchars($article['title']) ?></h3>
          <p class="excerpt"><?= nl2br(htmlspecialchars(mb_strimwidth(strip_tags($article['content']), 0, 120, '…'))) ?></p>
          <div class="meta">
            <span><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($article['created_at'])) ?></span>
            <span><i class="fas fa-hashtag"></i> <?= htmlspecialchars($article['tags']) ?></span>
          </div>
          <div class="actions">
            <a href="editarticle.php?id=<?= $article['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
<a href="deletearticle.php?id=<?= $article['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this article?');">
  <i class="fas fa-trash-alt"></i> Delete
</a>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </section>
  <script src="js/themeInit.js"></script>
</body>
</html>
