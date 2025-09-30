<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user'])) {
  header("Location: login.html");
  exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CampusConnect | Profile</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Your shared CSS (navbar, modal, profile‑card) -->
  <link rel="stylesheet" href="css/profile.css?v=5">
</head>
<body>

<!-- ───────── NAVBAR (unchanged) ───────── -->
<nav class="navbar">
  <div class="logo"><i class="fas fa-graduation-cap"></i>CampusConnect</div>
<ul class="nav-links">
    <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
    <li><a href="aboutus.php"><i class="fas fa-users"></i> About Us</a></li>
    <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
    <li><a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  <li>
    <button class="theme-toggle" id="toggleThemeBtn" title="Toggle Theme">
      <i class="fas fa-moon" id="themeIcon"></i>
    </button>
  </li>
</ul>

</nav>

<!-- ───────── PROFILE CARD ───────── -->
<main class="profile-container">
  <div class="avatar-wrapper">
    <img src="<?= $user['profile_img'] ?: 'https://i.pravatar.cc/170'; ?>" alt="Profile picture"
         class="profile-pic">
    <a href="editprofile.php" class="avatar-edit-btn" aria-label="Change profile picture">
      <i class="fas fa-camera"></i>
    </a>
  </div>

  <section class="bio">
    <h2>
  <span class="username"><?= htmlspecialchars($user['name']); ?></span>
  <?php if (!empty($user['is_verified'])): ?>
    <span class="verified-badge" aria-label="Verified user"></span>
  <?php endif; ?>
</h2>
    <p class="role"><?= ucfirst(htmlspecialchars($user['role'])); ?></p>

    <ul class="info-list">
      <li><i class="fas fa-envelope"></i>
          <a href="mailto:<?= htmlspecialchars($user['email']); ?>"><?= htmlspecialchars($user['email']); ?></a></li>
      <li><i class="fas fa-phone"></i>
          <a href="tel:<?= htmlspecialchars($user['phone']); ?>"><?= htmlspecialchars($user['phone']); ?></a></li>
      <li><i class="fas fa-university"></i><?= htmlspecialchars($user['college']); ?></li>
      <li><i class="fas fa-map-marker-alt"></i><?= htmlspecialchars($user['location']); ?></li>
    </ul>

    <a href="myarticles.php" class="btn-myarticles"><i class="fas fa-book-open"></i> My Articles</a>
  </section>
</main>

<!-- ───────── LOGOUT MODAL (unchanged markup) ───────── -->
<div id="logoutModal" class="modal-hidden">
  <div class="modal-backdrop"></div>

  <div class="modal-card">
    <dotlottie-player
      src="https://lottie.host/5bca6696-c7e5-41da-bfcd-1606d273448c/lfi8Syxodu.lottie"
      speed="1" loop autoplay
      style="width:220px;height:220px">
    </dotlottie-player>

    <h3>Leaving already?</h3>
    <p>Do you really want to log out of CampusConnect?</p>

    <div class="modal-actions">
      <button id="stayBtn"         class="btn-secondary">Stay</button>
      <button id="confirmLogoutBtn" class="btn-primary">
        <i class="fas fa-sign-out-alt"></i> Log&nbsp;out
      </button>
    </div>
  </div>
</div>

<!-- Lottie player support -->
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<!-- Shared logout logic -->
<script src="js/logout.js"></script>
<script src="js/profile.js"></script>
</body>
</html>
