import { enquiryDraftUrl } from './enquiry-draft.js';

const previewForm = document.querySelector('[data-contact-preview]');

if (previewForm) {
    const fields = previewForm.querySelector('fieldset');
    const serviceSelect = previewForm.elements.service;
    const requestedService = new URLSearchParams(window.location.search).get('service');
    if (serviceSelect && [...serviceSelect.options].some(option => option.value === requestedService)) {
        serviceSelect.value = requestedService;
    }

    previewForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const values = new FormData(previewForm);
        const service = previewForm.dataset.serviceTitle || serviceSelect.selectedOptions[0].textContent;
        const message = values.get('message').trim();
        const lines = [
            ...(message ? [message, ''] : []),
            'Name: ' + values.get('name').trim(),
            'Email: ' + values.get('email').trim(),
        ];
        const organisation = (values.get('organisation') || '').trim();
        if (organisation) lines.push('Organisation: ' + organisation);

        window.location.href = enquiryDraftUrl(previewForm.dataset.contactPreview, 'Algoritha enquiry: ' + service, lines);
    });

    fields.disabled = false;
}
