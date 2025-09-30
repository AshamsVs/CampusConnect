<?php
session_start();

/* ---------- 0. Login‑guard ---------- */
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
$user = $_SESSION['user'];

/* ---------- 1. Flash message ---------- */
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

/* ---------- 2. DB + optional hashtag filter ---------- */
require_once 'db_connect.php';

$filterTag = $_GET['tag'] ?? '';
$whereSql  = $bindVal = '';
if ($filterTag !== '') {
    $whereSql = 'WHERE a.tags LIKE ?';
    $bindVal  = "%#" . strtolower($filterTag) . "%";
}

$sql = "SELECT a.*,
               u.name        AS author_name,
               u.profile_img AS profile_pic,
               u.is_verified,  -- ADD THIS LINE!
               (SELECT COUNT(*) FROM article_likes    WHERE article_id = a.id) AS like_count,
               (SELECT COUNT(*) FROM article_comments WHERE article_id = a.id) AS comment_count
        FROM articles a
        JOIN users u ON a.user_id = u.id
        $whereSql
        ORDER BY like_count DESC, a.created_at DESC";



$stmt = $conn->prepare($sql);
if ($bindVal) $stmt->bind_param('s', $bindVal);
$stmt->execute();
$allArticles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Split: trending (top 3 by likes) + latest (rest, newest first)
$trendingArticles = array_slice($allArticles, 0, 3);
$latestArticles   = array_slice($allArticles, 3);
usort($latestArticles, fn($a,$b)=>strtotime($b['created_at'])-strtotime($a['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CampusConnect | Home</title>

  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>


<!-- NAVBAR -->
<nav class="navbar">
  <div class="logo"><i class="fas fa-graduation-cap"></i>CampusConnect</div>

<ul class="nav-links">
  <li><a href="home.php" class="active"><i class="fas fa-home"></i> Home</a></li>
  <li><a href="aboutus.php"><i class="fas fa-users"></i> About Us</a></li>
  <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
  <li><a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  <li>
    <button class="theme-toggle" id="toggleThemeBtn" title="Toggle Theme">
      <i class="fas fa-moon" id="themeIcon"></i>
    </button>
  </li>
</ul>

</nav>


<!-- FLASH BANNER -->
<?php if ($flash): ?>
  <div class="flash-popup" id="flashPopup">
    <i class="fas fa-check-circle"></i>&nbsp; <?= htmlspecialchars($flash) ?>
  </div>
  <script>
    setTimeout(()=>{const p=document.getElementById('flashPopup');
      if(p){p.classList.add('fade-out');setTimeout(()=>p.remove(),600);}},4000);
  </script>
<?php endif; ?>

<!-- HERO -->
<header class="hero">
  <h1>
  Welcome back,
  <span class="username"><?= htmlspecialchars($user['name']) ?></span>
  <?php if (!empty($user['is_verified'])): ?>
    <span class="verified-badge" aria-label="Verified user"></span>
  <?php endif; ?>
</h1>

  <p>Dive into vibrant student stories, trending articles, and powerful campus voices.</p>
  <p>Write bold. Read smart. Build the future — one post at a time.</p>
  <br>
  <a href="upload.php" class="Upload-btn"><i class="fas fa-plus-circle"></i> Upload New Article</a>
</header>

<!-- MAIN LAYOUT -->
<div class="container">
  <section class="feed">

    <!-- ───── Trending Articles ───── -->
    <h2><i class="fa-solid fa-bolt-lightning fa-beat-fade" style="color:#74C0FC;"></i> Trending Articles</h2>
    <?php foreach ($trendingArticles as $a): ?>
      <a href="articledetails.php?id=<?= (int)$a['id'] ?>" class="article-link">
        <div class="article-card trending-card">
          <img src="<?= htmlspecialchars($a['image'] ?: 'assets/default-article.jpg') ?>" alt="cover">
          <div class="card-content">
            <div class="author">
              <img src="<?= htmlspecialchars($a['profile_pic'] ?: 'https://i.pravatar.cc/40') ?>" alt="author">
              <span class="author-name">
                <?= htmlspecialchars($a['author_name']) ?>
                <?php if (!empty($a['is_verified'])): ?>
                <span class="verified-badge" aria-label="Verified user"></span>
                <?php endif; ?>
              </span>
            </div>

            <h3><?= htmlspecialchars($a['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars(mb_strimwidth(strip_tags($a['content']),0,150,'…'))) ?></p>

            <div class="meta">
              <span class="date"><i class="fa-regular fa-calendar"></i>
                <?= date('F j, Y', strtotime($a['created_at'])) ?>
              </span>
              <span class="hashtags">
                <?php foreach (explode(' ', $a['tags']) as $t):
                        if(!$t) continue; $clean = ltrim($t,'#'); ?>
                  <a href="home.php?tag=<?= urlencode($clean) ?>" class="tag-link">#<?= htmlspecialchars($clean) ?></a>
                <?php endforeach; ?>
              </span>
            </div>

            <div class="meta-interactions trending-meta">
              <span class="icon-text"><i class="fa-regular fa-heart"></i><?= $a['like_count'] ?></span>
              <span class="icon-text"><i class="fa-regular fa-comment"></i><?= $a['comment_count'] ?></span>
            </div>
          </div>
        </div>
      </a>
    <?php endforeach; ?>

    <!-- ───── Latest Articles ───── -->
    <h2 style="margin-top:2.5rem;"><i class="fa-solid fa-star" style="color:#74C0FC;"></i> Latest Articles</h2>
    <?php foreach ($latestArticles as $a): ?>
      <a href="articledetails.php?id=<?= (int)$a['id'] ?>" class="article-link">
        <div class="article-card">
          <img src="<?= htmlspecialchars($a['image'] ?: 'assets/default-article.jpg') ?>" alt="cover">
          <div class="card-content">
            <div class="author">
              <img src="<?= htmlspecialchars($a['profile_pic'] ?: 'https://i.pravatar.cc/40') ?>" alt="author">
              <span class="author-name">
                <?= htmlspecialchars($a['author_name']) ?>
                <?php if (!empty($a['is_verified'])): ?>
                <span class="verified-badge" aria-label="Verified user"></span>
                <?php endif; ?>
          </span>

            </div>

            <h3><?= htmlspecialchars($a['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars(mb_strimwidth(strip_tags($a['content']),0,150,'…'))) ?></p>

            <div class="meta">
              <span class="date"><i class="fa-regular fa-calendar"></i>
                <?= date('F j, Y', strtotime($a['created_at'])) ?>
              </span>
              <span class="hashtags">
                <?php foreach (explode(' ', $a['tags']) as $t):
                        if(!$t) continue; $clean = ltrim($t,'#'); ?>
                  <a href="home.php?tag=<?= urlencode($clean) ?>" class="tag-link">#<?= htmlspecialchars($clean) ?></a>
                <?php endforeach; ?>
              </span>
            </div>

            <div class="meta-interactions latest-meta">
              <span class="icon-text"><i class="fa-regular fa-heart"></i><?= $a['like_count'] ?></span>
              <span class="icon-text"><i class="fa-regular fa-comment"></i><?= $a['comment_count'] ?></span>
            </div>
          </div>
        </div>
      </a>
    <?php endforeach; ?>

    <?php if (empty($allArticles)): ?>
      <p class="no-articles-msg">No articles found<?= $filterTag ? ' for #'.htmlspecialchars($filterTag) : '' ?>.</p>
    <?php endif; ?>

  </section>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <?php if ($filterTag): ?>
      <div class="clear-filter">
        <span>Filtering by <strong>#<?= htmlspecialchars($filterTag) ?></strong></span>
        <a href="home.php" class="clear-filter-btn"><i class="fas fa-times-circle"></i> Clear</a>
      </div>
    <?php endif; ?>

    <h3><i class="fas fa-hashtag"></i> Explore by Department</h3>
    <ul class="hashtags-list">
      <?php foreach([
  'bca',
  'cms',
  'biotechnology',
  'botany',
  'chemistry',
  'bcom',
  'commerce-sf',
  'economics',
  'diet-fsm-sf',
  'english',
  'english-sf',
  'hindi',
  'history',
  'history-sf',
  'home-science',
  'malayalam',
  'mathematics',
  'physical-education',
  'physics',
  'political-science',
  'sociology',
  'statistics',
  'bvoc',
  'zoology'
]
 as $d): ?>
        <li><a href="home.php?tag=<?= urlencode($d) ?>">#<?= $d ?></a></li>
      <?php endforeach; ?>
    </ul>
  </aside>
</div>

<!-- LOGOUT MODAL -->
<div id="logoutModal" class="modal-hidden">
  <div class="modal-backdrop"></div>
  <div class="modal-card">
    <div class="lottie-center">
      <dotlottie-player src="https://lottie.host/5bca6696-c7e5-41da-bfcd-1606d273448c/lfi8Syxodu.lottie"
                        speed="1" loop autoplay style="width:220px;height:220px"></dotlottie-player>
    </div>
    <h3>Leaving already?</h3>
    <p>Do you really want to log out of CampusConnect?</p>
    <div class="modal-actions">
      <button id="stayBtn" class="btn-secondary">Stay</button>
      <button id="confirmLogoutBtn" class="btn-primary"><i class="fas fa-sign-out-alt"></i> Log out</button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>
<script src="js/logout.js"></script>
<script src="js/home.js"></script>
</body>
</html>
