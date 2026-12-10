(() => {
  const carousel = document.querySelector('.carousel');
  const track = carousel.querySelector('.carousel__track');
  const cards = [...track.querySelectorAll('.offering-card')];
  const controls = carousel.querySelector('.carousel__controls');
  const previous = controls.querySelector('.carousel__arrow--prev');
  const next = controls.querySelector('.carousel__arrow--next');
  const playback = controls.querySelector('.carousel__playback');
  const liveStatus = controls.querySelector('[aria-live]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const titles = cards.map(card => card.querySelector('h2, h3').textContent);
  const linkedCard = cards.findIndex(card => `#${card.id}` === window.location.hash);
  let selection;
  let positions;
  let target = null;
  let drag = null;
  let scrollTimer;
  let playbackTimer;
  let autoplayPreference;
  let inView = false;
  let hovering = false;
  let pointerDown = false;
  let announce = true;

  const pages = titles.map((title, index) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'carousel__page';
    button.setAttribute('aria-label', `Show ${title}`);
    button.setAttribute('aria-controls', track.id);
    button.addEventListener('click', () => goTo(index));
    return button;
  });

  function measurePositions() {
    const trackBounds = track.getBoundingClientRect();
    const viewportWidth = track.clientWidth;
    const scrollLeft = track.scrollLeft;
    positions = cards.map(card => {
      const bounds = card.getBoundingClientRect();
      return scrollLeft + bounds.left - trackBounds.left + (bounds.width - viewportWidth) / 2;
    });
  }

  function closestCard() {
    const current = track.scrollLeft;
    let nearest = 0;
    let distance = Math.abs(positions[0] - current);
    for (let index = 1; index < positions.length; index += 1) {
      const candidate = Math.abs(positions[index] - current);
      if (candidate < distance) {
        nearest = index;
        distance = candidate;
      }
    }
    return nearest;
  }

  function setCurrent(index) {
    if (selection === index) return;
    selection = index;
    pages.forEach((page, pageIndex) => {
      if (pageIndex === index) page.setAttribute('aria-current', 'true');
      else page.removeAttribute('aria-current');
    });
    previous.setAttribute('aria-disabled', index === 0);
    next.setAttribute('aria-disabled', index === cards.length - 1);
  }

  function goTo(index, smooth = true, announceSelection = true) {
    clearTimeout(scrollTimer);
    announce = announceSelection;
    const finalIndex = Math.max(0, Math.min(index, cards.length - 1));
    const position = positions[finalIndex];
    setCurrent(finalIndex);
    target = Math.abs(position - track.scrollLeft) > 1 ? finalIndex : null;
    track.scrollTo({ left: position, behavior: smooth && !motion.matches ? 'smooth' : 'instant' });
    schedulePlayback();
  }

  function settle() {
    if (drag?.active) return;
    if (target !== null && Math.abs(track.scrollLeft - positions[target]) > 2) return;
    target = null;
    const index = closestCard();
    setCurrent(index);
    if (announce) liveStatus.textContent = `${titles[index]}, ${index + 1} of ${cards.length}`;
  }

  function autoplayEnabled() {
    return autoplayPreference ?? !motion.matches;
  }

  function schedulePlayback() {
    clearTimeout(playbackTimer);
    const focused = carousel.querySelector(':focus');
    if (!autoplayEnabled() || !inView || document.hidden || hovering || pointerDown || (focused && focused !== playback)) return;

    playbackTimer = setTimeout(() => {
      const index = (selection + 1) % cards.length;
      goTo(index, index !== 0, false);
    }, 3000);
  }

  function updatePlaybackControl() {
    const playing = autoplayEnabled();
    playback.toggleAttribute('data-playing', playing);
    playback.setAttribute('aria-label', playing ? 'Pause automatic service scrolling' : 'Play automatic service scrolling');
    schedulePlayback();
  }

  previous.addEventListener('click', () => goTo(selection - 1));
  next.addEventListener('click', () => goTo(selection + 1));
  playback.addEventListener('click', () => {
    autoplayPreference = !autoplayEnabled();
    updatePlaybackControl();
  });

  track.addEventListener('keydown', event => {
    const destinations = { ArrowLeft: selection - 1, ArrowRight: selection + 1, Home: 0, End: cards.length - 1 };
    if (!Object.hasOwn(destinations, event.key)) return;
    event.preventDefault();
    goTo(destinations[event.key]);
  });

  track.addEventListener('scroll', () => {
    if (drag?.active) return;
    if (target === null) {
      setCurrent(closestCard());
      if (announce) schedulePlayback();
    }
    clearTimeout(scrollTimer);
    scrollTimer = setTimeout(settle, 140);
  }, { passive: true });

  track.addEventListener('wheel', event => {
    if (event.deltaX || event.shiftKey) {
      target = null;
      announce = true;
      schedulePlayback();
    }
  }, { passive: true });

  track.addEventListener('pointerdown', event => {
    target = null;
    announce = true;
    pointerDown = true;
    schedulePlayback();
    if (event.pointerType !== 'mouse' || event.button !== 0) return;
    track.scrollTo({ left: track.scrollLeft, behavior: 'instant' });
    drag = {
      id: event.pointerId,
      x: event.clientX,
      left: track.scrollLeft,
      index: closestCard(),
      card: cards.indexOf(event.target.closest('.offering-card')),
      link: event.target.closest('a'),
      active: false,
    };
  });

  track.addEventListener('pointermove', event => {
    if (event.pointerId !== drag?.id) return;
    const distance = event.clientX - drag.x;
    if (!drag.active && Math.abs(distance) < 5) return;
    if (!drag.active) {
      drag.active = true;
      track.setPointerCapture(event.pointerId);
      track.classList.add('is-dragging');
    }
    track.scrollLeft = drag.left - distance;
  });

  function finishDrag(event) {
    pointerDown = false;
    schedulePlayback();
    if (event.pointerId !== drag?.id) return;
    const { active, card, left, index, link } = drag;
    const distance = track.scrollLeft - left;
    let destination = closestCard();
    if (event.type === 'pointerup') {
      if (!active && card !== -1) destination = card;
      if (active && destination === index && Math.abs(distance) > 38) {
        destination = index + Math.sign(distance);
      }
    }
    drag = null;
    track.classList.remove('is-dragging');
    if (!active && link && event.type === 'pointerup') return;
    goTo(destination);
  }

  track.addEventListener('pointerup', finishDrag);
  track.addEventListener('pointercancel', finishDrag);
  track.addEventListener('lostpointercapture', finishDrag);
  track.addEventListener('pointerenter', event => {
    hovering = event.pointerType !== 'touch';
    schedulePlayback();
  });
  track.addEventListener('pointerleave', event => {
    hovering = false;
    if (!drag?.active && event.pointerType !== 'touch') {
      drag = null;
      pointerDown = false;
    }
    schedulePlayback();
  });
  carousel.addEventListener('focusin', schedulePlayback);
  carousel.addEventListener('focusout', () => queueMicrotask(schedulePlayback));
  document.addEventListener('visibilitychange', schedulePlayback);
  motion.addEventListener('change', updatePlaybackControl);

  controls.querySelector('.carousel__pages').append(...pages);
  controls.hidden = false;
  measurePositions();
  goTo(linkedCard < 0 ? 0 : linkedCard, false);
  updatePlaybackControl();
  new IntersectionObserver(([entry]) => {
    inView = entry.intersectionRatio >= .25;
    schedulePlayback();
  }, { threshold: .25 }).observe(track);
  new ResizeObserver(() => {
    measurePositions();
    goTo(selection, false);
  }).observe(track);
})();
