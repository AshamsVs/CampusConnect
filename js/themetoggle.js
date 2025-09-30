// js/themeToggle.js  – theme switcher shared site‑wide
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn  = document.getElementById('toggleThemeBtn');
  const themeIcon  = document.getElementById('themeIcon');

  /* 1 ‑ Starting theme */
  const savedTheme  = localStorage.getItem('theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const startInDark = savedTheme === 'dark' || (savedTheme === null && prefersDark);

  if (startInDark) {
    document.body.classList.add('dark-mode');
    themeIcon?.classList.replace('fa-moon', 'fa-sun');
  }

  /* 2 ‑ Click handler */
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      document.body.classList.add('theme-transition');
      themeIcon?.classList.add('icon-rotate');

      const isDark  = document.body.classList.toggle('dark-mode');
      const newMode = isDark ? 'dark' : 'light';

      if (themeIcon) {
        themeIcon.classList.replace(isDark ? 'fa-moon' : 'fa-sun',
                                    isDark ? 'fa-sun'  : 'fa-moon');
      }

      localStorage.setItem('theme', newMode);

      fetch('set_theme.php', {
        method : 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body   : 'theme=' + encodeURIComponent(newMode)
      })
      .catch(err => console.error('[Theme] Error:', err));

      setTimeout(() => {
        document.body.classList.remove('theme-transition');
        themeIcon?.classList.remove('icon-rotate');
      }, 500);
    });
  }
});
