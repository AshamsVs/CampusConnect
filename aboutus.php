<?php
session_start();
//Redirect to login if the user is not authenticated
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
// Logged‑in user info (use it anywhere on the page if desired)
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us • CampusConnect</title>
<!-- Custom CSS for this page -->
  <link rel="stylesheet" href="css/aboutus.css" />
<!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<!-- You already use Inter elsewhere; include if not in a global file -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" />
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo"><i class="fas fa-graduation-cap"></i>CampusConnect</div>
  <ul class="nav-links">
    <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
    <li><a href="aboutus.php" class="active"><i class="fas fa-users"></i> About Us</a></li>
    <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
    <li><a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      <li>
    <button class="theme-toggle" id="toggleThemeBtn" title="Toggle Theme">
      <i class="fas fa-moon" id="themeIcon"></i>
    </button>
      </li>
</ul>
</nav>

<!-- About Us Content -->
<section class="info-section">

<!-- About CampusConnect -->
  <div class="info-box">
    <h2>About CampusConnect</h2>
    <p>
      CampusConnect is a dynamic platform designed exclusively for college students and staff to
      <strong>share knowledge</strong>, post insightful articles, and foster a collaborative academic
      environment.
    </p>
    <p>
      Students can upload articles, notes, and images while peers interact through likes and comments.
      <strong>Trending content</strong> rises to the top, and
      <strong>department-specific hashtags</strong> make content easier to discover.
    </p>
    <p>This platform is proudly developed by BCA students from CMS College Kottayam:</p>
    <ul style="margin-left:1rem;">
      <li><strong>Ashams&nbsp;V&nbsp;Sunil</strong></li>
      <li><strong>Adwaith&nbsp;Ajith</strong></li>
      <li><strong>Vishnu&nbsp;P&nbsp;P</strong></li>
    </ul>
  </div>

<!-- Help Section -->
  <div class="info-box">
    <h2>Need Help?</h2>
    <p>
      If you encounter any issues or need assistance, feel free to contact our support team.
      We're happy to help you with login problems, article submissions, or general queries.
    </p>
    <p><i class="fas fa-envelope"></i> <a href="mailto:support@campusconnect.com">support@campusconnect.com</a></p>
    <p><i class="fas fa-phone"></i> <a href="tel:+91456655665">+91&nbsp;456&nbsp;655&nbsp;665</a></p>
  </div>

<!-- Help Us Grow Section -->
  <div class="info-box">
    <h2><i class="fas fa-hands-helping"></i> Help Us Grow</h2>
    <p>
      Help build our CampusConnect community by inviting friends, sharing content,
      and actively engaging with posts. Your participation makes a big difference!
    </p>
    <p>
      We're always open to suggestions, collaborations, and support from enthusiastic
      students and faculty members. Let's make <strong>CampusConnect</strong> the best
      academic platform together.
    </p>

    <a href="feedback.php" class="feedback-btn">Share Your Thoughts</a>
  </div>

  <!-- Community Guidelines Section -->
<div class="info-box">
  <h2><i class="fas fa-book"></i> Community Guidelines</h2>
  <p>To maintain a respectful and productive environment on CampusConnect, please follow these simple rules:</p>
  <ul style="margin-left: 1rem; list-style-type: disc;">
    <li><strong>Be respectful:</strong> Treat others with courtesy and kindness, even when you disagree.</li>
    <li><strong>Stay academic:</strong> Share useful content — notes, articles, insights — that benefit our college community.</li>
    <li><strong>Be original:</strong> Share your own thoughts and give credit when referencing others' work.</li>
    <li><strong>Use hashtags wisely:</strong> Tag departments or topics accurately to keep content organized.</li>
    <li><strong>Report misuse:</strong> If you see inappropriate content, please report it for review.</li>
  </ul>
</div>

</section>

<!-- Footer -->
<footer class="footer">
  <h3><i class="fas fa-share-alt"></i> Connect With Us</h3>
  <p>Follow us on social media for updates and inspiration.</p>
  <div class="social-icons">
    <a href="https://www.facebook.com/share/1AwkYxLFUx/"><i class="fab fa-facebook-f"></i></a>
    <a href="https://www.instagram.com/campusconnect.in?igsh=NTNxNWVkMmlncmll"><i class="fab fa-instagram"></i></a>
    <a href="https://x.com/campus23284?t=iykIYN2wXcpRqMVyvg5ZXQ&s=09"><i class="fab fa-x-twitter"></i></a>
    <a href="https://github.com/connectcampus26"><i class="fab fa-github"></i></a>
  </div>
  <small>&copy; 2025 CampusConnect. All rights reserved.</small>
</footer>

<div id="logoutModal" class="modal-hidden">
  <div class="modal-backdrop"></div>

  <div class="modal-card">
    <!-- your chosen dotlottie animation -->
    <dotlottie-player
      src="https://lottie.host/5bca6696-c7e5-41da-bfcd-1606d273448c/lfi8Syxodu.lottie"
      background="transparent"
      speed="1"
      loop
      autoplay
      style="width:130px;height:130px">
    </dotlottie-player>

    <h3>Leaving already?</h3>
    <p>Do you really want to log out of CampusConnect?</p>

    <div class="modal-actions">
      <button id="stayBtn" class="btn-secondary">Stay</button>
      <button id="confirmLogoutBtn" class="btn-primary">
        <i class="fas fa-sign-out-alt"></i> Log out
      </button>
    </div>
  </div>
</div>

<!-- Lottie support for .lottie files -->
<script
  src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
  type="module">
</script>

<!-- LOGOUT SCRIPT  -->
<script src="js/logout.js"></script>
<script src="js/themetoggle.js"></script>
</body>
</html>
