document.addEventListener('DOMContentLoaded', () => {

  /* THEME TOGGLE  */
  const toggleBtn  = document.getElementById('toggleThemeBtn');     
  const themeIcon  = document.getElementById('themeIcon');          

  // 1‑A.  Determine starting theme
  const savedTheme   = localStorage.getItem('theme');                          
  const prefersDark  = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const startInDark  = savedTheme === 'dark' || (savedTheme === null && prefersDark);

  if (startInDark) {
    document.body.classList.add('dark-mode');
    themeIcon?.classList.replace('fa-moon', 'fa-sun');
  }

  // 1‑B.  Click handler
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      console.log('Toggle clicked');

      // Trigger smooth transitions & icon spin
      document.body.classList.add('theme-transition');
      themeIcon?.classList.add('icon-rotate');

      // Toggle dark class
      const isDark  = document.body.classList.toggle('dark-mode');
      const newMode = isDark ? 'dark' : 'light';

      // Swap icon
      if (themeIcon) {
        themeIcon.classList.replace(isDark ? 'fa-moon' : 'fa-sun',
                                    isDark ? 'fa-sun'  : 'fa-moon');
      }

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

  /* ---------------------------------------------------------
     2. SIDEBAR HASHTAG FILTER
  --------------------------------------------------------- */
  const articles      = document.querySelectorAll('.article-card');
  const hashtagItems  = document.querySelectorAll('.hashtags-list li');
  const noArticlesMsg = document.getElementById('no-articles');

  if (hashtagItems.length) {
    hashtagItems.forEach(tagItem => {
      tagItem.addEventListener('click', () => {
        const selected  = tagItem.textContent.trim().toLowerCase();
        const wasActive = tagItem.classList.contains('active');

        // Reset state
        hashtagItems.forEach(li => li.classList.remove('active'));
        articles.forEach(card => {
          card.style.display = 'block';
          card.classList.remove('hidden');
        });
        if (noArticlesMsg) noArticlesMsg.style.display = 'none';

        // If user clicked same active tag → clear filter
        if (wasActive) return;

        // Activate chosen tag
        tagItem.classList.add('active');
        let visible = 0;

        articles.forEach(card => {
          const tagsText = (card.querySelector('.hashtags')?.textContent || '').toLowerCase();
          if (!tagsText.includes(selected)) {
            card.style.display = 'none';
            card.classList.add('hidden');
          } else {
            visible++;
          }
        });

        if (visible === 0 && noArticlesMsg) noArticlesMsg.style.display = 'block';
      });
    });
  }

});
