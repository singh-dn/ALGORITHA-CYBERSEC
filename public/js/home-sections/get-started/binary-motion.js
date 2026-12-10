(() => {
  const pattern = document.querySelector('.get-started__pattern');
  let visible = false;

  function syncMotion() {
    pattern.classList.toggle('is-visible', visible && !document.hidden);
  }

  const observer = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    syncMotion();
  });

  observer.observe(pattern);
  document.addEventListener('visibilitychange', syncMotion);
})();
