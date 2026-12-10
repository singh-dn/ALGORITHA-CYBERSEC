(() => {
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const reveals = new Map();
  const visible = new Set();
  let frame = 0;

  function addReveal(element) {
    const initialWords = 6;
    const textNodes = [];
    const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
    while (walker.nextNode()) textNodes.push(walker.currentNode);

    const words = [];
    for (const child of textNodes) {
      const line = document.createDocumentFragment();
      for (const token of child.textContent.split(/(\s+)/)) {
        if (!token) continue;
        if (!token.trim()) {
          line.append(token);
          continue;
        }

        const word = document.createElement('span');
        word.className = 'reveal-word';
        word.textContent = token;
        line.append(word);
        words.push(word);
      }
      child.replaceWith(line);
    }

    let previousProgress;
    const amounts = [];
    function update(viewport, top) {
      if (motion.matches) {
        element.classList.remove('is-revealing');
        previousProgress = undefined;
        return;
      }

      const start = viewport * .86;
      const end = viewport * .44;
      const progress = Math.max(0, Math.min(1, (start - top) / (start - end)));
      if (progress === previousProgress) return;
      previousProgress = progress;

      const revealed = initialWords + progress * (words.length - initialWords);
      words.forEach((word, index) => {
        const amount = Math.round(Math.max(0, Math.min(1, revealed - index)) * 100);
        if (amount === amounts[index]) return;
        amounts[index] = amount;
        word.style.setProperty('--reveal-focus', amount);
        word.classList.toggle('is-soft', amount < 100);
      });
      element.classList.add('is-revealing');
    }
    reveals.set(element, update);
  }

  document.querySelectorAll('.overview__headline, .commitment__statement').forEach(addReveal);

  function render() {
    frame = 0;
    const viewport = window.innerHeight;
    const positions = [...visible].map(element => [element, element.getBoundingClientRect().top]);
    for (const [element, top] of positions) reveals.get(element)(viewport, top);
  }

  function schedule() {
    if (!frame && visible.size > 0) frame = requestAnimationFrame(render);
  }

  const observer = new IntersectionObserver(entries => {
    for (const { target, isIntersecting } of entries) {
      if (isIntersecting) visible.add(target);
      else visible.delete(target);
    }
    schedule();
  });
  for (const element of reveals.keys()) observer.observe(element);

  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule);
  motion.addEventListener('change', schedule);
})();
