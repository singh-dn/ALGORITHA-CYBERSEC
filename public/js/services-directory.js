const tools = document.querySelector('[data-directory-tools]');
const filters = [...tools.querySelectorAll('[data-directory-filter]')];
const count = tools.querySelector('[data-directory-count]');
const cards = [...document.querySelectorAll('[data-directory-card]')];
const collections = [...document.querySelectorAll('[data-directory-collection]')];

for (const button of filters) {
  button.addEventListener('click', () => {
    const selected = button.dataset.directoryFilter;
    let visibleCount = 0;

    for (const card of cards) {
      const matches = selected === 'all' || card.dataset.directoryCard.split(' ').includes(selected);
      card.hidden = !matches;
      if (matches) visibleCount += 1;
    }

    for (const filter of filters) {
      filter.setAttribute('aria-pressed', String(filter === button));
    }
    for (const collection of collections) {
      collection.hidden = !collection.querySelector('[data-directory-card]:not([hidden])');
    }
    count.textContent = visibleCount + (visibleCount === 1 ? ' service' : ' services');
  });
}

tools.hidden = false;
