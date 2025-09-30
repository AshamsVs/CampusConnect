// articled.js  — like + comment logic
document.addEventListener("DOMContentLoaded", () => {

  /* ───────── Helpers ───────── */
  const articleId =
    document.getElementById("articleId")?.value ||
    new URLSearchParams(location.search).get("id");

  /** Escape HTML to avoid XSS */
  function escapeHtml(str) {
    const div = document.createElement("div");
    div.textContent = str;
    return div.innerHTML;
  }

  /** Build and return a DOM node for one comment */
function renderComment({ commenter_name, profile_img, created_at, comment, is_verified }) {
  const div = document.createElement("div");
  div.className = "comment-item";
  div.innerHTML = `
    <div class="comment-header">
      <img src="${profile_img || 'https://i.pravatar.cc/40'}" class="comment-user-pic" />
      <div>
        <p class="comment-user-name">
          ${commenter_name}
          ${is_verified ? '<span class="verified-badge" title="Verified user"></span>' : ''}
        </p>
        <p class="comment-date">${new Date(created_at).toLocaleString()}</p>
      </div>
    </div>
    <p class="comment-text">${escapeHtml(comment)}</p>
  `;
  return div;
}

  /* ───────── LIKE SECTION ───────── */
  const likeIcon  = document.getElementById("likeIcon");
  const heartIcon = document.getElementById("heartIcon");
  const likeCount = document.getElementById("likeCount");

  if (likeIcon && heartIcon && likeCount && articleId) {
    likeIcon.addEventListener("click", () => {
      fetch("toggle_like.php", {
        method : "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body   : `article_id=${encodeURIComponent(articleId)}`
      })
        .then(r => r.json())
        .then(d => {
          if (d.error) return alert(d.error);

          likeCount.textContent = d.like_count;

          if (d.liked) {
            heartIcon.classList.replace("fa-regular", "fa-solid");
            heartIcon.classList.add("fa-bounce");
            heartIcon.style.color = "#ff0000";
            setTimeout(() => heartIcon.classList.remove("fa-bounce"), 800);
          } else {
            heartIcon.classList.replace("fa-solid", "fa-regular");
            heartIcon.style.color = "";
          }
        })
        .catch(() => alert("Failed to update like."));
    });
  }

  /* ───────── COMMENT SECTION ───────── */
  const commentsList = document.getElementById("commentsList");
  const commentForm  = document.querySelector(".comment-form");
  const textarea     = commentForm?.querySelector("textarea");
  const commentCount = document.getElementById("commentCount");

  /** Initial load of all comments */
  function loadComments() {
    if (!articleId || !commentsList) return;

    fetch(`get_comments.php?article_id=${encodeURIComponent(articleId)}`)
      .then(r => r.json())
      .then(arr => {
        commentsList.innerHTML = "";
        if (!Array.isArray(arr)) return;
arr.forEach(c => {
  commentsList.appendChild(
    renderComment({
      commenter_name: c.commenter_name || c.name,
      profile_img   : c.profile_img,
      created_at    : c.created_at,
      comment       : c.comment,
      is_verified   : c.is_verified 
    })
  );
});

      })
      .catch(console.error);
  }
  loadComments();

  /** Handle comment form submission */
  if (commentForm && textarea) {
    commentForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const text = textarea.value.trim();
      if (!text) return;

      fetch("post_comment.php", {               // <-- keep your own endpoint name
        method : "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body   : `article_id=${encodeURIComponent(articleId)}&comment=${encodeURIComponent(text)}`
      })
        .then(r => r.json())
        .then(d => {
          if (d.error) return alert(d.error);

          /* d.comment now contains commenter_name, profile_img, created_at, comment */
          if (d.comment) {
            commentsList.prepend(renderComment(d.comment));
          }

          textarea.value = "";

          /* Increment the comment counter in the UI */
          if (commentCount) {
            commentCount.textContent =
              Number(commentCount.textContent || "0") + 1;
          }
        })
        .catch(() => alert("Could not post comment."));
    });
  }
});
