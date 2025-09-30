
/* ----- Logout modal logic ------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
  const modal      = document.getElementById('logoutModal');
  const logoutBtn  = document.getElementById('logoutBtn');
  const stayBtn    = document.getElementById('stayBtn');
  const confirmBtn = document.getElementById('confirmLogoutBtn');
  const backdrop   = modal.querySelector('.modal-backdrop');

  if (!(modal && logoutBtn && stayBtn && confirmBtn)) return;

  /* helper */
  const hideModal = () => modal.classList.add('modal-hidden');

  /* show modal */
  logoutBtn.addEventListener('click', e => {
    e.preventDefault();
    modal.classList.remove('modal-hidden');
  });

  /* hide on Stay or backdrop or Esc key */
  stayBtn.addEventListener('click', hideModal);
  backdrop.addEventListener('click', hideModal);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && !modal.classList.contains('modal-hidden')) hideModal();
  });

  /* proceed to real logout */
  confirmBtn.addEventListener('click', () => {
    window.location.href = 'logout.php';   // <-- make sure this file exists
  });
});