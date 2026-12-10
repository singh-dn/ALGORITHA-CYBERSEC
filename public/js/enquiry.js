const form = document.querySelector('[data-enquiry-form]');

if (form) {
    const status = form.querySelector('[data-enquiry-status]');
    const button = form.querySelector('button[type="submit"]');
    const token = form.elements.csrf_token;
    const service = form.elements.service;
    const requested = new URLSearchParams(location.search).get('service');

    if ([...service.options].some(option => option.value === requested)) {
        service.value = requested;
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        button.disabled = true;
        status.hidden = true;

        try {
            const headers = { Accept: 'application/json' };
            if (!token.value) {
                const url = new URL(form.action);
                url.searchParams.set('source_path', form.elements.source_path.value);
                const response = await fetch(url, { headers });
                if (!response.ok) throw new Error();
                token.value = (await response.json()).token;
            }

            const response = await fetch(form.action, { method: 'POST', headers, body: new FormData(form) });
            const result = await response.json();

            if (response.ok) {
                form.reset();
                token.value = '';
                status.className = 'form-status success';
                status.textContent = result.message;
            } else {
                if (response.status === 403) token.value = '';
                status.className = 'form-status error';
                status.textContent = result.message;
            }
        } catch {
            status.className = 'form-status error';
            status.textContent = 'The form could not reach the server. Please try again.';
        } finally {
            status.hidden = false;
            status.focus();
            button.disabled = false;
        }
    });
}
