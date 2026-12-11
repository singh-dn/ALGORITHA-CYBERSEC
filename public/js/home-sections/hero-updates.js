const ticker = document.querySelector('.alg-certin-ticker');

ticker?.addEventListener('click', () => {
    const paused = ticker.classList.toggle('is-paused');
    ticker.setAttribute('aria-pressed', String(paused));
});

const auditTab = document.querySelector('.alg-tab');

auditTab?.addEventListener('click', () => {
    const service = document.querySelector('#cybersecurity-enquiry select[name="service"]');
    const auditService = 'is-audit-regulatory-compliance';
    if (service?.querySelector(`option[value="${auditService}"]`)) {
        service.value = auditService;
    }
});
