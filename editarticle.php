<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];
$articleId = $_GET['id'] ?? 0;

// Fetch article
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $articleId, $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    echo "<h2>Article not found or access denied.</h2>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Article</title>
  <link rel="stylesheet" href="css/editarticle.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <section class="edit-section">
    <div class="edit-container">
      <h1><i class="fas fa-pen-nib"></i> Edit Your Article</h1>
      <form action="updatearticle.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="article_id" value="<?= $article['id'] ?>">

        <label>Title</label>
      
        <input type="text" name="title" value="<?= htmlspecialchars($article['title']) ?>" required>

        <label>Content</label>
    
        <textarea name="content" rows="8" required><?= htmlspecialchars($article['content']) ?></textarea>

        <label>Tags (space-separated)</label>

        <input type="text" name="tags" value="<?= htmlspecialchars($article['tags']) ?>">

        <label>Current Image</label>
        <img src="<?= htmlspecialchars($article['image']) ?>" alt="Current Image" class="preview-img">

 <!-- File Upload -->
<div class="file-upload">
  <label for="article_image" class="custom-file-label">
    <i class="fas fa-image"></i>
    <span id="fileLabelText">Change Image</span>
  </label>
  <input type="file" name="article_image" id="article_image" accept="image/*" />
</div>


        <div class="form-buttons">
          <button type="submit" class="btn-update"><i class="fas fa-save"></i> Save Changes</button>
          <a href="myarticles.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
      </form>
    </div>
  </section>
  <script>
document.addEventListener('DOMContentLoaded', () => {
  const fileInput  = document.getElementById('article_image');
  const labelText  = document.getElementById('fileLabelText');
  const previewImg = document.querySelector('.preview-img'); // current <img>

  fileInput.addEventListener('change', () => {
    if (fileInput.files.length) {
      const file = fileInput.files[0];
      labelText.textContent = file.name;        

      
      if (previewImg && file.type.startsWith('image/')) {
        previewImg.src = URL.createObjectURL(file);
      }
    } else {
      labelText.textContent = 'Choose New Image'; // fallback
    }
  });
});
</script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const isDark = localStorage.getItem("theme") === "dark";
      if (isDark) {
        document.body.classList.add("dark-mode");
      }
    });
  </script>

</body>
</html>
