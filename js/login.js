document.addEventListener("DOMContentLoaded", () => {
  const form       = document.getElementById("loginForm");
  const errorMsg   = document.getElementById("errorMsg");
  const toggleBtn  = document.getElementById("themeToggle");
  const themeIcon  = toggleBtn?.querySelector("i");
  const body       = document.body;

  // ───── 1. Load saved theme or system preference ─────
  const savedTheme  = localStorage.getItem("theme");
  const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
  const startDark   = savedTheme === "dark" || (savedTheme === null && prefersDark);

  if (startDark) {
    body.classList.add("dark-mode");
    themeIcon?.classList.replace("fa-moon", "fa-sun");
  }

  // ───── 2. Handle Theme Toggle ─────
  toggleBtn?.addEventListener("click", () => {
    body.classList.add("theme-transition");
    themeIcon?.classList.add("icon-rotate");

    const isDark = body.classList.toggle("dark-mode");
    const newMode = isDark ? "dark" : "light";

    themeIcon?.classList.replace(isDark ? "fa-moon" : "fa-sun", isDark ? "fa-sun" : "fa-moon");
    localStorage.setItem("theme", newMode);

    fetch("set_theme.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "theme=" + encodeURIComponent(newMode)
    }).catch(err => console.error("[Theme Save Failed]", err));

    setTimeout(() => {
      body.classList.remove("theme-transition");
      themeIcon?.classList.remove("icon-rotate");
    }, 500);
  });

  // ───── 3. Handle Login Submission ─────
  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const uprn = document.getElementById("uprn").value.trim();
    const password = document.getElementById("password").value.trim();

    // Validation
    if (!/^\d{9}$/.test(uprn)) {
      errorMsg.textContent = "UPRN must be a 9-digit number.";
      return;
    }
    if (password.length < 4 || password.length > 6) {
      errorMsg.textContent = "Password must be 6 characters.";
      return;
    }

    // If validation passes, submit form immediately
    errorMsg.textContent = "";
    form.submit();
  });
});
