const columnCount = 73;
const frameHeight = 768;
const traceFps = 30;
const lastFrame = 86;
const framesPerKeyframe = 6;
const forwardDuration = lastFrame / traceFps;
const returnDuration = 3.6;
const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

const palette = new Image();

const visibleWaves = new Set();
let animationFrame = null;
let lastPaint = -Infinity;

function referenceFrame(seconds) {
  const phase = seconds % (forwardDuration + returnDuration);
  if (phase <= forwardDuration) return phase * traceFps;

  // Ease the return so a short reference can play on a continuous loop.
  const progress = (phase - forwardDuration) / returnDuration;
  return lastFrame * (0.5 + 0.5 * Math.cos(Math.PI * progress));
}

function drawKeyframe(paint, keyframe) {
  paint.drawImage(palette, 0, keyframe * frameHeight, columnCount, frameHeight,
    0, 0, columnCount, frameHeight);
}

function render(paint, seconds) {
  const frame = referenceFrame(seconds);
  const keyframe = Math.min(14, Math.floor(frame / framesPerKeyframe));
  const start = keyframe * framesPerKeyframe;
  const end = Math.min(lastFrame, start + framesPerKeyframe);
  const mix = (frame - start) / (end - start);

  drawKeyframe(paint, keyframe);
  if (mix > 0) {
    paint.globalAlpha = mix;
    drawKeyframe(paint, keyframe + 1);
    paint.globalAlpha = 1;
  }
}

function pause(wave, now) {
  if (wave.startedAt === null) return;
  wave.elapsed += (now - wave.startedAt) / 1000;
  wave.startedAt = null;
}

function animate(now) {
  if (now - lastPaint >= 1000 / traceFps - 1) {
    for (const wave of visibleWaves) {
      wave.startedAt ??= now;
      render(wave.paint, wave.elapsed + (now - wave.startedAt) / 1000);
    }
    lastPaint = now;
  }
  animationFrame = requestAnimationFrame(animate);
}

function syncPlayback() {
  const canAnimate = !motion.matches && !document.hidden && visibleWaves.size > 0;
  if (canAnimate) {
    animationFrame ??= requestAnimationFrame(animate);
    return;
  }

  if (animationFrame !== null) cancelAnimationFrame(animationFrame);
  animationFrame = null;
  lastPaint = -Infinity;

  const now = performance.now();
  for (const wave of visibleWaves) {
    pause(wave, now);
    if (motion.matches) render(wave.paint, 0);
  }
}

async function initializeWaves() {
  try {
    palette.src = '/assets/home-sections/assets/blue-wave-colors.webp';
    await palette.decode();
  } catch {
    return; // Keep the CSS gradient if the animation asset fails to load.
  }

  const waves = new Map();
  const observer = new IntersectionObserver(entries => {
    const now = performance.now();
    for (const entry of entries) {
      const wave = waves.get(entry.target);
      if (entry.isIntersecting) {
        visibleWaves.add(wave);
      } else {
        pause(wave, now);
        visibleWaves.delete(wave);
      }
    }
    syncPlayback();
  });

  for (const section of document.querySelectorAll('.blue-wave')) {
    const canvas = section.querySelector('canvas');
    const paint = canvas?.getContext('2d', { alpha: false });
    if (!paint) continue;

    render(paint, 0);
    section.classList.add('is-wave-ready');
    waves.set(section, { paint, elapsed: 0, startedAt: null });
    observer.observe(section);
  }

  motion.addEventListener('change', syncPlayback);
  document.addEventListener('visibilitychange', syncPlayback);
}

const waitingForWave = new IntersectionObserver((entries, observer) => {
  if (!entries.some(entry => entry.isIntersecting)) return;

  observer.disconnect();
  void initializeWaves();
}, { rootMargin: '160px' });

document.querySelectorAll('.blue-wave').forEach(section => waitingForWave.observe(section));
