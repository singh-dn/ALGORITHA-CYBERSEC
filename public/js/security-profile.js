(() => {
  const profile = document.querySelector('.profile');
  const find = selector => profile.querySelector(selector);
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
  search();
  profile.classList.add('ready');
})();
