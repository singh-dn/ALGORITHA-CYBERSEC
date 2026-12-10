const glyphs = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789/+*:.-=<>[]{}';
const pickGlyph = () => glyphs[Math.floor(Math.random() * glyphs.length)];

function initMatrix(matrix) {
  const canvas = matrix.querySelector('canvas');
  const wordmark = matrix.querySelector('.footer-matrix__wordmark');
  const image = wordmark.querySelector('img');
  const ctx = canvas.getContext('2d');
  const stencil = document.createElement('canvas');
  const mask = stencil.getContext('2d', { willReadFrequently: true });

  if (!ctx || !mask) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const frameInterval = 1000 / 30;
  const pointer = { x: 0, y: 0, active: false, pulseUntil: 0 };
  let cells = [];
  let width = 0;
  let height = 0;
  let scale = 0;
  let cellSize = 0;
  let frame = 0;
  let lastFrame = 0;
  let lastScramble = 0;
  let visible = false;

  function paint(now, animate) {
    ctx.clearRect(0, 0, width, height);
    const scramble = animate && now - lastScramble >= 110;
    if (scramble) lastScramble = now;
    const repel = animate && (pointer.active || now < pointer.pulseUntil);
    const radius = Math.min(116, width * .2);

    for (const cell of cells) {
      if (scramble && Math.random() < .045) cell.glyph = pickGlyph();

      if (animate) {
        if (repel) {
          const dx = cell.baseX - pointer.x;
          const dy = cell.baseY - pointer.y;
          const distance = Math.hypot(dx, dy);
          if (distance > .1 && distance < radius) {
            const force = 5.6 * (1 - distance / radius) ** 1.35 / distance;
            cell.vx += dx * force;
            cell.vy += dy * force;
          }
        }

        cell.vx = (cell.vx + (cell.baseX - cell.x) * .13) * .78;
        cell.vy = (cell.vy + (cell.baseY - cell.y) * .13) * .78;
        cell.x += cell.vx;
        cell.y += cell.vy;
      }

      const offset = Math.abs(cell.x - cell.baseX) + Math.abs(cell.y - cell.baseY);
      ctx.fillStyle = cell.inWordmark ? '#eef7ff' : '#81b5ff';
      ctx.globalAlpha = Math.min(1, cell.alpha + offset * .014);
      ctx.fillText(cell.glyph, cell.x, cell.y);
    }
    ctx.globalAlpha = 1;
  }

  function resize() {
    if (!visible || !image.naturalWidth) return;

    const bounds = canvas.getBoundingClientRect();
    const logo = wordmark.getBoundingClientRect();
    const artwork = image.getBoundingClientRect();
    const nextWidth = Math.round(bounds.width);
    const nextHeight = Math.round(bounds.height);
    if (!nextWidth || !nextHeight || !logo.width || !logo.height) return;

    const nextScale = Math.min(window.devicePixelRatio || 1, 2, Math.sqrt(1_600_000 / (nextWidth * nextHeight)));
    if (nextWidth === width && nextHeight === height && nextScale === scale) return;
    width = nextWidth;
    height = nextHeight;
    scale = nextScale;
    cellSize = Math.min(9, Math.max(3, logo.width / 110));

    canvas.width = Math.round(width * scale);
    canvas.height = Math.round(height * scale);
    ctx.setTransform(canvas.width / width, 0, 0, canvas.height / height, 0, 0);
    ctx.font = `600 ${(cellSize * .96).toFixed(1)}px ui-monospace, monospace`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    // Sample only the visible crop, using the same geometry as the static logo.
    stencil.width = Math.ceil(logo.width);
    stencil.height = Math.ceil(logo.height);
    mask.drawImage(image, artwork.left - logo.left, artwork.top - logo.top, artwork.width, artwork.height);
    const alpha = mask.getImageData(0, 0, stencil.width, stencil.height).data;
    const left = logo.left - bounds.left;
    const top = logo.top - bounds.top;
    const columns = Math.floor(width / cellSize);
    const rows = Math.floor(height / cellSize);
    const startX = (width - (columns - 1) * cellSize) / 2;
    const startY = (height - (rows - 1) * cellSize) / 2;
    cells = [];

    for (let row = 0; row < rows; row++) {
      const y = startY + row * cellSize;
      const py = Math.floor(y - top);
      for (let column = 0; column < columns; column++) {
        const x = startX + column * cellSize;
        const px = Math.floor(x - left);
        const inWordmark = px >= 0 && px < stencil.width && py >= 0 && py < stencil.height
          && alpha[(py * stencil.width + px) * 4 + 3] > 100;
        if (!inWordmark && Math.random() >= .028) continue;

        cells.push({
          baseX: x, baseY: y, x, y, vx: 0, vy: 0, inWordmark,
          glyph: pickGlyph(),
          alpha: inWordmark ? .64 + Math.random() * .36 : .07 + Math.random() * .11,
        });
      }
    }

    paint(0, false);
    matrix.dataset.ready = '';
  }

  function tick(now) {
    if (now - lastFrame >= frameInterval - 1) {
      lastFrame = now;
      paint(now, true);
    }
    frame = requestAnimationFrame(tick);
  }

  function updateAnimation() {
    cancelAnimationFrame(frame);
    if (visible && !document.hidden && !reducedMotion.matches && cells.length) {
      frame = requestAnimationFrame(tick);
    } else if (cells.length && reducedMotion.matches) {
      pointer.active = false;
      pointer.pulseUntil = 0;
      for (const cell of cells) {
        cell.x = cell.baseX;
        cell.y = cell.baseY;
        cell.vx = 0;
        cell.vy = 0;
      }
      paint(0, false);
    }
  }

  function positionPointer(event) {
    const bounds = canvas.getBoundingClientRect();
    pointer.x = event.clientX - bounds.left;
    pointer.y = event.clientY - bounds.top;
  }

  canvas.addEventListener('pointermove', (event) => {
    if (reducedMotion.matches || event.pointerType === 'touch') return;
    positionPointer(event);
    pointer.active = true;
  }, { passive: true });

  canvas.addEventListener('pointerleave', () => { pointer.active = false; });
  canvas.addEventListener('pointerdown', (event) => {
    if (reducedMotion.matches || event.pointerType !== 'touch') return;
    positionPointer(event);
    pointer.pulseUntil = performance.now() + 130;
  }, { passive: true });

  image.addEventListener('load', () => {
    resize();
    updateAnimation();
  });

  if ('ResizeObserver' in window) {
    new ResizeObserver(resize).observe(matrix);
  } else {
    window.addEventListener('resize', resize);
  }

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      if (!visible) pointer.active = false;
      resize();
      updateAnimation();
    }).observe(matrix);
  } else {
    visible = true;
    resize();
    updateAnimation();
  }

  document.addEventListener('visibilitychange', updateAnimation);
  reducedMotion.addEventListener('change', updateAnimation);
}

const footerMatrix = document.querySelector('.footer-matrix');
if (footerMatrix) initMatrix(footerMatrix);
