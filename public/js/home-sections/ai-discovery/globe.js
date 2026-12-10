(() => {
  const videos = document.querySelectorAll('[data-ambient-video]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const visible = new Set();

  function syncPlayback(video) {
    if (visible.has(video) && !document.hidden && !motion.matches) {
      video.play().catch(() => {
        // The poster still represents the globe when playback is unavailable.
      });
    } else {
      video.pause();
    }
  }

  const observer = new IntersectionObserver(entries => {
    for (const { target, isIntersecting } of entries) {
      if (isIntersecting) visible.add(target);
      else visible.delete(target);
      syncPlayback(target);
    }
  });

  videos.forEach(video => observer.observe(video));
  document.addEventListener('visibilitychange', () => videos.forEach(syncPlayback));
  motion.addEventListener('change', () => videos.forEach(syncPlayback));
})();
