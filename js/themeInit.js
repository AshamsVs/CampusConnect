document.addEventListener('DOMContentLoaded', () => {
  const saved = localStorage.getItem('theme');        
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const shouldDark = saved === 'dark' || (saved === null && prefersDark);

  if (shouldDark) document.body.classList.add('dark-mode');
});
