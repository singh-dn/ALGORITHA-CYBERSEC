const gridLabels = [
  'audit.sbom(strict)',
  'sig.check(sha256)',
  'tls.verify(session)',
  'trace.syscall(ok)',
  'ioc.match(clean)',
  'records.index(ready)',
  'logs.check(integrity)',
  'review.access(scope)'
];

function renderTypewriter(text, phrases, elapsed) {
  const cycle = 4.4;
  const time = elapsed + 1.55;
  const phase = time % cycle;
  const phrase = phrases[Math.floor(time / cycle) % phrases.length];
  const visibleText = phrase.slice(0, Math.floor(phase / 0.058) + 1);

  text.toggleAttribute('data-exiting', phase >= cycle - 0.19);
  if (text.textContent !== visibleText) text.textContent = visibleText;
}

function initGrid(hero, canvas) {
  const ctx = canvas.getContext('2d');
  if (!ctx) return null;

  const typewriter = hero.querySelector('.aph-typewriter');
  const phrases = [typewriter.textContent, 'Penetration Testing', 'Adversary Emulation'];
  const frameInterval = 1000 / 30;
  const pixelBudget = 1600000;
  let width = 0;
  let height = 0;
  let cell = 64;
  let columns = 0;
  let rows = 0;
  let tiles = [];
  let contours = new Path2D();
  let pointer = null;
  let ripples = [];
  let animation = 0;
  let lastFrame = 0;
  let elapsed = 0;
  let paused = true;
  let visible = true;

  function newTile(phase = 0, replacementIndex = -1) {
    const occupied = new Set(tiles.filter((_, index) => index !== replacementIndex).map((tile) => tile.slot));
    const freeSlots = [];
    const rightSlots = [];
    for (let slot = 0; slot < columns * rows; slot++) {
      if (occupied.has(slot)) continue;
      freeSlots.push(slot);
      if (slot % columns >= Math.floor(columns * 0.43)) rightSlots.push(slot);
    }
    const candidates = width >= 780 && rightSlots.length && Math.random() < 0.68 ? rightSlots : freeSlots;
    const slot = candidates[Math.floor(Math.random() * candidates.length)];
    const duration = 5 + Math.random() * 4;
    return {
      slot,
      column: (slot % columns) * 2,
      row: Math.floor(slot / columns),
      label: gridLabels[Math.floor(Math.random() * gridLabels.length)],
      duration,
      start: elapsed - duration * phase,
      pale: Math.random() < 0.34
    };
  }

  function resize() {
    width = canvas.clientWidth;
    height = canvas.clientHeight;
    if (!width || !height) return;

    cell = width < 640 ? 48 : 64;
    columns = Math.max(1, Math.floor(width / (cell * 2)));
    rows = Math.max(1, Math.floor(height / cell));
    const scale = Math.min(window.devicePixelRatio || 1, 1.5, Math.sqrt(pixelBudget / (width * height)));
    canvas.width = Math.max(1, Math.round(width * scale));
    canvas.height = Math.max(1, Math.round(height * scale));
    ctx.setTransform(canvas.width / width, 0, 0, canvas.height / height, 0, 0);
    const tileCount = Math.min(width < 640 ? 5 : 9, columns * rows);
    tiles = [];
    for (let index = 0; index < tileCount; index++) {
      tiles.push(newTile((index + 0.5) / tileCount));
    }
    contours = buildContours();
    pointer = null;
    ripples = [];
    draw();
  }

  // The same curve defines each printed contour and the light moving along it.
  function contourPoint(t, lane) {
    const spread = Math.sin(t * Math.PI) ** 2;
    return {
      x: width * (0.15 + t * 0.93),
      y: height * (0.12 + 0.58 * t - 0.20 * Math.sin(t * Math.PI * 2.1))
        + (lane - 0.5) * Math.min(height * 0.27, 170) * (0.24 + 0.76 * spread)
    };
  }

  function buildContours() {
    const path = new Path2D();
    const lanes = width < 640 ? 11 : 21;
    for (let i = 0; i < lanes; i++) {
      for (let step = 0; step <= 96; step++) {
        const { x, y } = contourPoint(step / 96, i / (lanes - 1));
        if (step === 0) path.moveTo(x, y);
        else path.lineTo(x, y);
      }
    }
    return path;
  }

  function drawContours() {
    ctx.strokeStyle = '#a4dcff45';
    ctx.stroke(contours);
    const lanes = width < 640 ? [0.5] : [0.2, 0.5, 0.8];
    lanes.forEach((lane, index) => {
      const t = (elapsed / (17 + index * 3) + 0.35 * index + 0.18) % 1;
      const head = contourPoint(t, lane);
      const tailT = Math.max(0, t - 0.075);
      const tail = contourPoint(tailT, lane);
      const trail = ctx.createLinearGradient(tail.x, tail.y, head.x, head.y);
      trail.addColorStop(0, 'transparent');
      trail.addColorStop(1, '#d7f4ffdc');
      ctx.globalAlpha = Math.min(1, t * 20, (1 - t) * 20);
      ctx.strokeStyle = trail;
      ctx.beginPath();
      ctx.moveTo(tail.x, tail.y);
      for (let step = 1; step <= 12; step++) {
        const point = contourPoint(tailT + (t - tailT) * step / 12, lane);
        ctx.lineTo(point.x, point.y);
      }
      ctx.stroke();
      ctx.beginPath();
      ctx.arc(head.x, head.y, 1.9, 0, Math.PI * 2);
      ctx.fillStyle = '#e4f7ff';
      ctx.fill();
    });
    ctx.globalAlpha = 1;
  }

  function drawIntersections() {
    ctx.strokeStyle = '#c2dfff55';
    ctx.beginPath();
    for (let x = cell; x < width; x += cell * 2) {
      for (let y = cell; y < height; y += cell * 2) {
        ctx.moveTo(x - 3, y + 0.5);
        ctx.lineTo(x + 4, y + 0.5);
        ctx.moveTo(x + 0.5, y - 3);
        ctx.lineTo(x + 0.5, y + 4);
      }
    }
    ctx.stroke();
  }

  function drawTile(tile, index) {
    const progress = (elapsed - tile.start) / tile.duration;
    if (progress >= 1) {
      tiles[index] = newTile(0, index);
      return;
    }

    const glow = Math.sin(progress * Math.PI);
    const x = tile.column * cell;
    const y = tile.row * cell;
    const tileWidth = cell * 2;

    ctx.globalAlpha = glow * 0.18;
    ctx.fillStyle = tile.pale ? '#bbd9ff' : '#629fff';
    ctx.fillRect(x + 1, y + 1, tileWidth - 1, cell - 1);

    ctx.globalAlpha = glow * 0.38;
    ctx.strokeStyle = '#b4d3ff';
    ctx.strokeRect(x + 0.5, y + 0.5, tileWidth, cell);

    ctx.globalAlpha = glow * 0.66;
    ctx.fillStyle = '#e1edff';
    ctx.fillText(tile.label, x + 7, y + cell - 11, tileWidth - 14);
    ctx.globalAlpha = 1;
  }

  function drawPointer() {
    if (!pointer) return;
    const { x, y } = pointer;
    ctx.strokeStyle = '#b6d7ff96';
    ctx.setLineDash([3, 4]);
    ctx.beginPath();
    ctx.moveTo(x + 0.5, 0);
    ctx.lineTo(x + 0.5, height);
    ctx.moveTo(0, y + 0.5);
    ctx.lineTo(width, y + 0.5);
    ctx.stroke();
    ctx.setLineDash([]);

    ctx.fillStyle = '#bedcff';
    ctx.fillRect(x - 2, y - 2, 5, 5);
    const label = '0x' + (0x7f00 + (x / cell) * 16 + y / cell).toString(16).toUpperCase();
    ctx.fillText(label, x > width - 65 ? Math.max(4, x - 51) : x + 9, y < 30 ? y + 17 : y - 9);
  }

  function draw() {
    if (!width || !height) return;
    ctx.clearRect(0, 0, width, height);
    ctx.lineWidth = 1;
    ctx.font = `500 ${cell === 48 ? 9 : 10.5}px ui-monospace, Consolas, monospace`;
    drawIntersections();
    drawContours();
    tiles.forEach(drawTile);
    drawPointer();

    ripples = ripples.filter(({ start }) => elapsed - start < 0.7);
    for (const { x, y, start } of ripples) {
      const progress = (elapsed - start) / 0.7;
      const size = 12 + 145 * progress;
      ctx.globalAlpha = 0.68 * (1 - progress);
      ctx.strokeStyle = '#bedcff';
      ctx.strokeRect(x - size / 2, y - size / 2, size, size);
    }
    ctx.globalAlpha = 1;
  }

  function tick(now) {
    if (now - lastFrame >= frameInterval - 1) {
      elapsed += Math.min((now - lastFrame) / 1000, 0.12);
      lastFrame = now;
      renderTypewriter(typewriter, phrases, elapsed);
      draw();
    }
    animation = requestAnimationFrame(tick);
  }

  function schedule() {
    cancelAnimationFrame(animation);
    const running = !paused && !document.hidden && visible;
    hero.dataset.animating = String(running);
    if (!running) return;
    lastFrame = performance.now();
    animation = requestAnimationFrame(tick);
  }

  function gridPoint(event) {
    const bounds = canvas.getBoundingClientRect();
    return {
      x: Math.round((event.clientX - bounds.left) / cell) * cell,
      y: Math.round((event.clientY - bounds.top) / cell) * cell
    };
  }

  hero.addEventListener('pointermove', (event) => {
    pointer = !paused && event.pointerType !== 'touch' && !event.target.closest('a, button')
      ? gridPoint(event) : null;
  }, { passive: true });

  hero.addEventListener('pointerleave', () => { pointer = null; });
  hero.addEventListener('click', (event) => {
    if (paused || event.target.closest('a, button')) return;
    ripples.push({ ...gridPoint(event), start: elapsed });
  });

  if ('ResizeObserver' in window) {
    new ResizeObserver(resize).observe(canvas);
  } else {
    window.addEventListener('resize', resize);
  }
  resize();

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      schedule();
    }).observe(canvas);
  }
  document.addEventListener('visibilitychange', schedule);

  return (value) => {
    paused = value;
    if (paused) {
      typewriter.textContent = phrases[0];
      typewriter.removeAttribute('data-exiting');
      pointer = null;
      ripples = [];
      draw();
    }
    schedule();
  };
}

const hero = document.querySelector('.algoritha-pill-hero');
if (hero) {
  const setGridPaused = initGrid(hero, hero.querySelector('#algoritha-hero-grid'));
  if (setGridPaused) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    reducedMotion.addEventListener('change', (event) => setGridPaused(event.matches));
    setGridPaused(reducedMotion.matches);
  }
}
