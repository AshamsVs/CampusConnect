<?php
session_start();
include("db_connect.php");

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
  header("Location: login.html");
  exit();
}

$user = $_SESSION['user'];
$user_id = $user['id'];
$success = '';
$error = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["profile_pic"])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["profile_pic"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    if (!in_array($_FILES["profile_pic"]["type"], $allowedTypes)) {
        $error = "Please upload a JPG, PNG, or GIF image.";
    } else {
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $targetFilePath)) {
            $query = "UPDATE users SET profile_img = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $targetFilePath, $user_id);

            if ($stmt->execute()) {
                $_SESSION['user']['profile_img'] = $targetFilePath;
                $user['profile_img'] = $targetFilePath;
                $success = "Profile picture updated successfully!";
            } else {
                $error = "Database update failed. Please try again.";
            }
        } else {
            $error = "File upload failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Profile Picture • CampusConnect</title>
  <link rel="stylesheet" href="css/editprofile.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
<div class="edit-container">
  <h2>Update Profile Picture</h2>

  <?php if ($success): ?>
    <div class="flash-popup success" id="flashPopup">
      <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
    </div>
  <?php elseif ($error): ?>
    <div class="flash-popup error" id="flashPopup">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form action="" method="POST" enctype="multipart/form-data">
    <!-- Image Preview -->
    <div class="preview-wrapper">
      <img id="preview" src="<?= htmlspecialchars(($user['profile_img'] ?: 'https://i.pravatar.cc/150') . '?v=' . time()) ?>" alt="Current Profile Picture">
    </div>

    <!-- Choose & Save Buttons in Same Row -->
    <div class="upload-row">
      <label class="upload-btn">
        <i class="fas fa-folder-open"></i> <span>Choose Image</span>
        <input type="file" name="profile_pic" accept="image/*" onchange="previewImage(event)" required>
      </label>

      <button type="submit" class="submit-btn">
        <i class="fas fa-save"></i> <span>Save Changes</span>
      </button>
    </div>

    <!-- Cancel Button Centered -->
    <div class="cancel-row">
      <a href="profile.php" class="cancel-btn">Cancel</a>
    </div>
  </form>
</div>

<!-- JavaScript -->
<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
      document.getElementById('preview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }

  const flash = document.getElementById('flashPopup');
  if (flash) {
    setTimeout(() => {
      flash.style.opacity = '0';
      setTimeout(() => flash.remove(), 600);
    }, 3000);
    
  }
  document.addEventListener('DOMContentLoaded', () => {
  const KEY = 'theme';
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const stored = localStorage.getItem(KEY);               
  const useDark = stored === 'dark' || (stored === null && prefersDark);

  if (useDark) document.body.classList.add('dark-mode');
  document.body.classList.add('theme-transition');       
});
</script>
</body>
</html>
