const domainSection = document.querySelector('#domains');
const cards = [...domainSection.querySelectorAll('.domain-card')];

function expandCard(selected) {
  for (const card of cards) {
    const open = card === selected;
    card.classList.toggle('is-open', open);
    card.querySelector('.domain-tab').setAttribute('aria-expanded', String(open));
    card.querySelector('.domain-body').inert = !open;
  }
}

cards.forEach((card, index) => {
  const tab = card.querySelector('.domain-tab');
  tab.addEventListener('click', () => expandCard(card));
  tab.addEventListener('keydown', event => {
    const offsets = { ArrowRight: 1, ArrowLeft: -1, ArrowDown: 1, ArrowUp: -1 };
    if (!(event.key in offsets)) return;
    event.preventDefault();
    const next = cards[(index + offsets[event.key] + cards.length) % cards.length];
    expandCard(next);
    next.querySelector('.domain-tab').focus();
  });
});
