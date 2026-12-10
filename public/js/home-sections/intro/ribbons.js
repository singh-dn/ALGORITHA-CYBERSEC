(() => {
  const ribbons = document.querySelector('.opening__ribbons');
  let inView = false;

  for (const track of ribbons.querySelectorAll('.opening__ribbon-track')) {
    const group = track.firstElementChild;
    // One copy replaces the outgoing group and the last covers both edges.
    track.append(group.cloneNode(true), group.cloneNode(true));
  }
  ribbons.classList.add('has-motion');

  function updatePlayback() {
    ribbons.classList.toggle('is-visible', inView && !document.hidden);
  }

  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    updatePlayback();
  }).observe(ribbons);
  document.addEventListener('visibilitychange', updatePlayback);
})();
