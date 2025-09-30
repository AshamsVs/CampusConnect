<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.html");
  exit();
}

/* --- Flash message (e.g. “Title is required”, etc.) --- */
$flashMessage = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Upload Article</title>

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Page CSS -->
  <link rel="stylesheet" href="css/upload.css">
</head>
<body>
  <div class="dark-bg-animation"></div>
  <section class="upload-section">
    <div class="upload-container">

      <?php if ($flashMessage): ?>
        <div class="flash-message">
          <?= htmlspecialchars($flashMessage) ?>
        </div>
      <?php endif; ?>

      <h2 class="upload-heading"><i class="fas fa-upload"></i> Upload New Article</h2>

      <form class="upload-form"
            action="save_upload.php"
            method="POST"
            enctype="multipart/form-data"
            autocomplete="off">
          <div aria-live="polite" aria-atomic="true" class="sr-only" id="error-announcer"></div>

        <!-- Title -->
        <label class="input-label" for="title">
          <i class="fa-solid fa-heading" style="color:#0f29f0;"></i> Article Title
        </label>
        <input type="text" id="title" name="title" placeholder="Article Title" required>

        <!-- Content -->
        <label class="input-label" for="content">
          <i class="fas fa-pen-nib" style="color:#0f29f0;"></i> Write your article here
        </label>
        <textarea id="content" name="content" rows="8" placeholder="Write your article here…" required></textarea>

        <!-- Tags -->
        <label class="input-label" for="tags">
          <i class="fas fa-tags" style="color:#0f29f0;"></i> Tags (e.g. #bca #cms)
        </label>
        <input type="text" id="tags" name="tags" placeholder="Tags (e.g. #bca #cms)" required>

        <!-- Image -->
<div class="file-upload">
  <input type="file" id="image" name="image" accept="image/*" hidden>
  <label for="image" class="custom-file-label">
    <i class="fas fa-image"></i> Choose Image
  </label>
  <span id="file-name" class="file-name">No file chosen</span>

  <!-- Add this for the image preview -->
  <div class="image-preview" id="imagePreview" style="display:none;">
    <img src="" alt="Image Preview" id="previewImg" />
  </div>
</div>


        <!-- Buttons -->
        <div class="buttons-container">
          <button type="submit" class="submit-btn">
            <i class="fas fa-paper-plane"></i> Submit Article
          </button>
          <a href="home.php" class="back-home-btn">
            <i class="fas fa-arrow-left"></i> Back to Home
          </a>
        </div>
      </form>
    </div>
  </section>
  <script src="js/upload.js" defer></script>
</body>
</html>
