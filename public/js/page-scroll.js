const desktopMotion = window.matchMedia('(any-pointer: fine) and (prefers-reduced-motion: no-preference)');
const root = document.scrollingElement;
let frame = 0;
let position = 0;
let destination = 0;
let previousTime = 0;

function stop() {
  cancelAnimationFrame(frame);
  frame = 0;
}

function advance(now) {
  const remaining = destination - position;
  if (Math.abs(remaining) < 1) {
    window.scrollTo({ top: destination, behavior: 'instant' });
    frame = 0;
    return;
  }

  const elapsed = Math.max(0, Math.min(40, now - previousTime));
  previousTime = now;
  position += remaining * (1 - Math.exp(-elapsed / 64));
  window.scrollTo({ top: position, behavior: 'instant' });
  frame = requestAnimationFrame(advance);
}

function hasLocalScroll(event) {
  for (const element of event.composedPath()) {
    if (element === root || element === document.body) break;
    if (!(element instanceof Element)) continue;

    if (element.matches('dialog[open], textarea, select, [contenteditable]:not([contenteditable="false"]), input[type="number"], input[type="range"]')) {
      return true;
    }
    if (element.scrollHeight > element.clientHeight + 1 && /^(auto|scroll|overlay)$/.test(getComputedStyle(element).overflowY)) {
      return true;
    }
  }
  return false;
}

function scrollWheel(event) {
  const mode = event.deltaMode;
  const { deltaX, deltaY } = event;
  // Small or fractional pixel deltas already give precision devices a smooth native scroll.
  const precise = mode === WheelEvent.DOM_DELTA_PIXEL && (Math.abs(deltaY) < 40 || !Number.isInteger(deltaY));
  if (event.defaultPrevented || !event.cancelable || precise || deltaX || !deltaY
    || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || hasLocalScroll(event)) {
    stop();
    return;
  }

  const unit = mode === WheelEvent.DOM_DELTA_LINE ? 16 : mode === WheelEvent.DOM_DELTA_PAGE ? root.clientHeight : 1;
  const delta = deltaY * unit;
  const current = window.scrollY;
  const sameDirection = frame && Math.sign(destination - position) === Math.sign(delta);
  const maximum = Math.max(0, root.scrollHeight - root.clientHeight);
  const next = Math.max(0, Math.min(maximum, (sameDirection ? destination : current) + delta));
  if (!frame && next === current) return;

  event.preventDefault();
  destination = next;
  if (!sameDirection) position = current;
  if (!frame) {
    previousTime = performance.now();
    frame = requestAnimationFrame(advance);
  }
}

function updatePreference() {
  stop();
  if (desktopMotion.matches) {
    window.addEventListener('wheel', scrollWheel, { passive: false });
  } else {
    window.removeEventListener('wheel', scrollWheel);
  }
}

for (const type of ['keydown', 'pointerdown', 'focusin', 'hashchange', 'popstate', 'resize', 'pagehide']) {
  window.addEventListener(type, stop, { capture: true, passive: true });
}
document.addEventListener('visibilitychange', stop);
desktopMotion.addEventListener('change', updatePreference);
updatePreference();
