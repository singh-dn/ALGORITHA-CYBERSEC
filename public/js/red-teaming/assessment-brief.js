(() => {
  const section = document.querySelector('.assessment-brief');
  if (!section) return;

  const form = section.querySelector('.assessment-brief__card');
  const input = form.querySelector('.assessment-brief__input');
  const entry = form.querySelector('.assessment-brief__entry');
  const typed = form.querySelector('.assessment-brief__typed');
  const options = form.querySelector('.assessment-brief__options');
  const samples = [...options.querySelectorAll('[data-command]')].map(button => button.dataset);
  const playback = form.querySelector('.assessment-brief__playback');
  const response = form.querySelector('.assessment-brief__response');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let next = 0;
  let timer;
  let frame;
  let visible = false;
  let paused = false;
  let queryInProgress;

  function stop(finish = false) {
    window.clearTimeout(timer);
    window.cancelAnimationFrame(frame);
    if (finish && queryInProgress) input.value = queryInProgress;
    queryInProgress = undefined;
    entry.classList.remove('is-typing');
  }

  function schedule(delay) {
    window.clearTimeout(timer);
    if (!visible || paused || motion.matches || document.hidden) return;

    timer = window.setTimeout(() => {
      const sample = samples[next];
      next = (next + 1) % samples.length;
      type(sample.query, () => schedule(2700));
    }, delay);
  }

  function type(query, onComplete) {
    stop();
    if (motion.matches) {
      input.value = query;
      onComplete?.();
      return;
    }

    queryInProgress = query;
    input.value = '';
    typed.textContent = '';
    entry.classList.add('is-typing');
    const start = performance.now();

    function write(now) {
      const count = Math.floor((now - start) / 28);
      const partial = query.slice(0, count);
      input.value = partial;
      typed.textContent = partial;
      if (count < query.length) {
        frame = window.requestAnimationFrame(write);
      } else {
        stop();
        onComplete?.();
      }
    }

    frame = window.requestAnimationFrame(write);
  }

  function pause() {
    paused = true;
    playback.textContent = 'Play demo';
    stop(true);
  }

  input.addEventListener('focus', pause);
  input.addEventListener('input', () => {
    response.hidden = true;
  });
  input.addEventListener('keydown', event => {
    if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;
    event.preventDefault();
    form.requestSubmit();
  });

  options.addEventListener('toggle', () => {
    if (options.open) pause();
  });
  options.addEventListener('click', event => {
    const button = event.target.closest('[data-command]');
    if (!button) return;

    pause();
    options.open = false;
    response.hidden = true;
    options.querySelector('summary').focus();
    type(button.dataset.query);
  });

  form.addEventListener('submit', event => {
    event.preventDefault();
    pause();
    options.open = false;
    const command = input.value.trim().split(/\s+/, 1)[0].toLowerCase();
    const sample = samples.find(option => option.command === command);
    response.hidden = false;
    const available = samples.map(option => option.command).join(', ');
    response.textContent = sample?.response ?? ('Choose a sample from + or enter one of these commands: ' + available + '.');
  });

  playback.addEventListener('click', () => {
    if (!paused) {
      pause();
      return;
    }

    paused = false;
    response.hidden = true;
    playback.textContent = 'Pause demo';
    schedule(0);
  });

  const observer = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) schedule(450);
    else stop(true);
  }, { threshold: .25 });
  observer.observe(form);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop(true);
    else schedule(450);
  });
  motion.addEventListener('change', () => {
    playback.hidden = motion.matches;
    if (motion.matches) stop(true);
    else schedule(450);
  });

  input.readOnly = false;
  options.hidden = false;
  playback.hidden = motion.matches;
  form.querySelector('.assessment-brief__run').disabled = false;
})();
