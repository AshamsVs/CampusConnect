document.addEventListener('DOMContentLoaded', () => {

  /* 1. THEME TOGGLE  (localStorage + MySQL + OS preference)*/
  const toggleBtn  = document.getElementById('toggleThemeBtn'); // <button>
  const themeIcon  = document.getElementById('themeIcon');      // <i class="fa‑moon/fa‑sun">

  // 1‑A.  Determine initial theme
  const savedTheme   = localStorage.getItem('theme');                           // 'light' | 'dark' | null
  const prefersDark  = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const startInDark  = savedTheme === 'dark' || (savedTheme === null && prefersDark);

  if (startInDark) {
    document.body.classList.add('dark-mode');
    themeIcon?.classList.replace('fa-moon', 'fa-sun');
  }

  // 1‑B.  Click handler
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      // Smooth transition class
      document.body.classList.add('theme-transition');
      themeIcon?.classList.add('icon-rotate');

      // Toggle dark class
      const isDark  = document.body.classList.toggle('dark-mode');
      const newMode = isDark ? 'dark' : 'light';

      // Swap icon
      themeIcon.classList.toggle('fa-moon', !isDark);
      themeIcon.classList.toggle('fa-sun',  isDark);

      // Persist locally
      localStorage.setItem('theme', newMode);

      // Persist for logged‑in user
      fetch('set_theme.php', {
        method : 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body   : 'theme=' + encodeURIComponent(newMode)
      })
      .then(res => { if(!res.ok) throw new Error('Theme save failed'); return res.text(); })
      .then(msg => console.info('[Theme] Saved to DB:', msg))
      .catch(err => console.error('[Theme] Error:', err));

      // Cleanup helper classes
      const TRANS_MS = 500;
      setTimeout(() => {
        document.body.classList.remove('theme-transition');
        themeIcon?.classList.remove('icon-rotate');
      }, TRANS_MS);
    });
  }

});