(() => {
  const profile = document.querySelector('.profile');
  const find = selector => profile.querySelector(selector);
  const list = find('#product-list');
  const products = [...list.children];
  const dots = find('.pagination');
  const expand = find('.expand');
  const prev = find('.prev');
  const next = find('.next');
  const status = find('#visible-products');
  const perPage = () => Number(getComputedStyle(list).getPropertyValue('--visible')) || 3;
  let size = perPage();
  let page = 0;
  let all = false;

  function render() {
    const pages = Math.ceil(products.length / size);
    page = (page + pages) % pages;
    const start = page * size;
    products.forEach((product, i) => {
      product.hidden = !all && (i < start || i >= start + size);
    });
    if (dots.childElementCount !== pages) {
      dots.replaceChildren();
      for (let i = 0; i < pages; i++) {
        const dot = document.createElement('button');
        dot.setAttribute('aria-label', 'Show ' + products.slice(i*size, (i+1)*size)
          .map(p => p.querySelector('h3').textContent.replace(/TM$/, '')).join(', '));
        dot.addEventListener('click', () => {page = i; render()});
        dots.append(dot);
      }
    }
    [...dots.children].forEach((dot,i) => dot.setAttribute('aria-current',String(i === page)));
    prev.hidden = next.hidden = dots.hidden = all;
    expand.setAttribute('aria-expanded', String(all));
    expand.textContent = all ? 'Show fewer' : 'View all ' + products.length;
    status.textContent = all ? 'All platforms shown' :
      'Showing ' + (start + 1) + ' to ' + Math.min(start + size, products.length) + ' of ' + products.length + ' platforms';
    list.classList.remove('changed');
    requestAnimationFrame(() => list.classList.add('changed'));
  }
  prev.addEventListener('click', () => { page--; render() });
  next.addEventListener('click', () => { page++; render() });
  expand.addEventListener('click', () => { all = !all; render() });
  let origin;
  list.addEventListener('touchstart', e => { origin = e.touches.length === 1 ? e.touches[0] : null }, {passive:true});
  list.addEventListener('touchend', e => {
    if (!origin || all) return;
    const dx = e.changedTouches[0].clientX - origin.clientX;
    const dy = e.changedTouches[0].clientY - origin.clientY;
    if (Math.abs(dx) > Math.max(45,Math.abs(dy)*1.4)) {
      page += dx < 0 ? 1 : -1;
      render();
    }
    origin = null;
  }, {passive:true});
  window.addEventListener('resize', () => {
    const fresh = perPage();
    if (size !== fresh) {
      page = Math.floor(page * size / fresh);
      size = fresh;
      render();
    }
  });
  const input = find('.search input');
  const services = [...profile.querySelectorAll('.service-list li')];
  const normalize = text => text.toLowerCase().replace(/[^a-z0-9]+/g, '');
  function search() {
    const terms = input.value.trim().split(/\s+/).map(normalize).filter(Boolean);
    let matches = 0;
    for (const item of services) {
      const text = normalize(item.textContent);
      item.hidden = !terms.every(term => text.includes(term));
      if (!item.hidden) matches++;
    }
    find('.service-list').hidden = !find('.service-list').querySelector('li:not([hidden])');
    find('.defence').hidden = !find('.defence li:not([hidden])');
    find('.results').textContent = !terms.length ? '' : !matches ? 'No matches. Try a different service or acronym.' :
      matches + (matches === 1 ? ' matching service' : ' matching services');
  }
  input.addEventListener('input', search);
  render();
  search();
  profile.classList.add('ready');
})();
