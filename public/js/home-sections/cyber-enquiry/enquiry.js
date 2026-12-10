import { enquiryDraftUrl } from '../../enquiry-draft.js';

const section = document.querySelector('.cyber-enquiry');
const form = section.querySelector('.cyber-enquiry__form');
const review = section.querySelector('.cyber-enquiry__review');
const summary = review.querySelector('dl');
const draftLink = review.querySelector('[data-enquiry-draft]');
const sendButton = review.querySelector('[data-enquiry-send]');
const labels = [
  ['name', 'Full name'],
  ['email', 'Email address'],
  ['organisation', 'Organisation'],
  ['domain', 'Security domain'],
  ['message', 'Enquiry'],
];
let confirmed = false;

if (typeof review.showModal === 'function') {
  form.querySelector('.contact-submit').textContent = 'Review enquiry';

  form.addEventListener('submit', event => {
    if (confirmed) {
      confirmed = false;
      return;
    }
    event.preventDefault();

    const values = new FormData(form);
    const draftLines = [];
    summary.replaceChildren();
    for (const [field, label] of labels) {
      const value = values.get(field).trim();
      if (!value) continue;

      const term = document.createElement('dt');
      term.textContent = label;
      const detail = document.createElement('dd');
      detail.textContent = value;
      summary.append(term, detail);
      if (draftLink) draftLines.push(label + ': ' + value);
    }
    if (draftLink) {
      draftLink.href = enquiryDraftUrl(form.dataset.draftRecipient, 'Algoritha enquiry: Cybersecurity', draftLines);
    }
    review.showModal();
  });

  sendButton?.addEventListener('click', () => {
    review.close();
    if (!form.reportValidity()) return;
    confirmed = true;
    form.requestSubmit();
  });

  if (draftLink) form.querySelector('fieldset').disabled = false;
}
