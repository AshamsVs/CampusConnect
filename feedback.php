<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];

// Get feedback status once (if set), then unset
$feedback_status = $_SESSION['feedback_status'] ?? null;
unset($_SESSION['feedback_status']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Share Your Feedback | CampusConnect</title>
<link rel="stylesheet" href="css/feedback.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<section class="feedback-section">
    <div class="feedback-box">
        <h1><i class="fas fa-comment-dots"></i> Share Your Feedback</h1>
        <p>Help us improve CampusConnect! Share your thoughts, suggestions, or report any issues. Your input matters.</p>

        <form action="submit_feedback.php" method="POST">
            <div class="form-group">
                <label for="feedback"><i class="fas fa-pen"></i> Your Thoughts</label>
                <textarea id="feedback" name="feedback" placeholder="Write your thoughts..." required></textarea>
            </div>

            <div class="rating-box">
                <label><i class="fas fa-star"></i> Rate Your Experience</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5">
                    <label for="star5" title="Excellent"><i class="fas fa-star"></i></label>

                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="Very Good"><i class="fas fa-star"></i></label>

                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="Good"><i class="fas fa-star"></i></label>

                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="Fair"><i class="fas fa-star"></i></label>

                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="Poor"><i class="fas fa-star"></i></label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Submit Feedback</button>
                <a href="home.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</section>

<!-- Feedback Popups -->
<div id="feedback-success" class="feedback-popup">
  <i class="fas fa-check-circle fa-4x"></i>
  <h2>Thank You!</h2>
  <p>Your feedback has been submitted successfully.</p>
</div>

<div id="feedback-error" class="feedback-popup error">
  <i class="fas fa-exclamation-circle fa-4x"></i>
  <h2>Oops!</h2>
  <p>Something went wrong. Please try again.</p>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // dark mode
    if(localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    // PHP sends null if no submission
    const status = "<?php echo $feedback_status ?? ''; ?>";

    if(status === 'success'){
        const popup = document.getElementById('feedback-success');
        popup.classList.add('show');
        setTimeout(() => {
            popup.classList.remove('show');
            window.location.href = 'aboutus.php';
        }, 2500);
    }

    if(status === 'error'){
        const popup = document.getElementById('feedback-error');
        popup.classList.add('show');
        setTimeout(() => {
            popup.classList.remove('show');
            window.location.href = 'aboutus.php';
        }, 2500);
    }
});

document.addEventListener("DOMContentLoaded", () => {
    // Dark mode
    if(localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    const status = "<?php echo $feedback_status ?? ''; ?>";

    if(status === 'success' || status === 'error') {
        const popup = status === 'success' ? document.getElementById('feedback-success') : document.getElementById('feedback-error');
        popup.classList.add('show');


        setTimeout(() => {
            popup.classList.add('fade-out');e
            setTimeout(() => {
                window.location.href = 'aboutus.php'; 
            }, 500);
        }, 2500); 
    }
});
</script>

</body>
</html>
