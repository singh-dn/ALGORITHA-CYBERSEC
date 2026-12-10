const siteNav = document.querySelector('[data-site-nav]');

if (siteNav) {
    function closeNavigation() {
        siteNav.querySelectorAll('details[open]').forEach((details) => {
            details.open = false;
        });
    }

    siteNav.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;

        const openMenu = event.target.closest('details[open]')
            ?? siteNav.querySelector('details[open]');
        if (!openMenu) return;

        event.preventDefault();
        openMenu.open = false;
        openMenu.querySelector('summary').focus();
    });

    document.addEventListener('click', (event) => {
        if (!siteNav.contains(event.target)) closeNavigation();
    });

    siteNav.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !siteNav.contains(event.relatedTarget)) closeNavigation();
    });

    const mobileDrawer = siteNav.querySelector('.site-nav-drawer');
    const mobileServices = mobileDrawer.querySelector('.site-nav-services');
    mobileDrawer.addEventListener('toggle', () => {
        if (!mobileDrawer.open) mobileServices.open = false;
    });

    window.matchMedia('(min-width: 900px)').addEventListener('change', closeNavigation);
}

document.querySelector('[data-focus]')?.focus();
