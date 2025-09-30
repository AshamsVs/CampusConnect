<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

require_once 'db_connect.php';

$currentUserId = $_SESSION['user']['id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid article ID.";
    exit();
}

$articleId = (int) $_GET['id'];

/* fetch article, likes, and comment count */
$stmt = $conn->prepare("
    SELECT a.*,
           u.name  AS author_name,
           u.profile_img,
           u.is_verified,
           (SELECT COUNT(*) FROM article_likes    WHERE article_id = a.id)                     AS like_count,
           (SELECT COUNT(*) FROM article_likes    WHERE article_id = a.id AND user_id = ?)    AS user_liked,
           (SELECT COUNT(*) FROM article_comments WHERE article_id = a.id)                     AS comment_count
    FROM articles a
    JOIN users   u ON a.user_id = u.id
    WHERE a.id = ?
");

$stmt->bind_param("ii", $currentUserId, $articleId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Article not found.";
    exit();
}

$article = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($article['title']); ?></title>
  <link rel="stylesheet" href="css/articledetails.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
<div class="container">
  <article class="article-card">
    <!-- ===== Article Header ===== -->
    <header class="article-header">
      <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
      <div class="author-info">
        <img src="<?php echo htmlspecialchars($article['profile_img'] ?: 'https://i.pravatar.cc/80'); ?>" class="author-photo" alt="Author" />
        <div>
          <p class="author-name">
  <?php echo htmlspecialchars($article['author_name']); ?>
  <?php if (!empty($article['is_verified'])): ?>
    <span class="verified-badge" aria-label="Verified author"></span>
  <?php endif; ?>
</p>

          <p class="publish-date">Published on <?php echo date('F j, Y', strtotime($article['created_at'])); ?></p>
        </div>
      </div>
    </header>

    <!-- ===== Article Body ===== -->
    <section class="article-content">
      <?php if ($article['image']): ?>
        <img src="<?php echo htmlspecialchars($article['image']); ?>" class="article-image" alt="Article Image" />
      <?php endif; ?>
      <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
    </section>

    <!-- ===== Footer ===== -->
    <footer class="article-footer">
      <div class="hashtags">
        <?php foreach (explode(' ', $article['tags']) as $tag): ?>
          <span><?php echo htmlspecialchars($tag); ?></span>
        <?php endforeach; ?>
      </div>

      <div class="interactions">
        <!-- Like icon -->
        <span id="likeIcon" data-article-id="<?php echo $articleId; ?>" style="cursor:pointer;">
          <i id="heartIcon" class="fa-<?php echo $article['user_liked'] ? 'solid' : 'regular'; ?> fa-heart"></i>
          <span id="likeCount"><?php echo $article['like_count']; ?></span>
        </span>

        <!-- Comment count -->
        <span class="icon-text">
          <i class="fa-regular fa-comment"></i>
          <span id="commentCount"><?php echo $article['comment_count']; ?></span>
        </span>
      </div>
    </footer>

    <!-- ===== Comments Section ===== -->
    <section class="comments-section">
      <h3>Comments</h3>

      <!-- hidden ID + list container for JS -->
      <input type="hidden" id="articleId" value="<?php echo $articleId; ?>">
      <div id="commentsList"></div>

      <!-- comment form -->
      <form class="comment-form">
        <textarea name="comment" placeholder="Add a comment..." required></textarea>
        <div class="comment-buttons">
          <a href="home.php" class="back-home-btn"><i class="fas fa-arrow-left"></i> Back to Home</a>
          <button type="submit">Post Comment</button>
        </div>
      </form>
    </section>
  </article>
</div>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('theme') === 'dark') {
      // add the class to <body>, where your CSS is listening
      document.body.classList.add('dark-mode');
    }
  });
</script>
<script src="js/articled.js"></script>
</body>
</html>
