import './bootstrap';

const navShell = document.querySelector('[data-nav-shell]');
const navToggle = document.querySelector('[data-nav-toggle]');
const navBackdrop = document.querySelector('[data-nav-backdrop]');
const desktopNavigation = window.matchMedia('(min-width: 1024px)');

function isNavigationOpen() {
    return desktopNavigation.matches
        ? navShell.dataset.desktopNav === 'open'
        : navShell.dataset.nav === 'open';
}

function setNavigationOpen(isOpen) {
    if (!navShell || !navToggle) {
        return;
    }

    if (desktopNavigation.matches) {
        navShell.dataset.desktopNav = isOpen ? 'open' : 'closed';
    } else {
        navShell.dataset.nav = isOpen ? 'open' : 'closed';
    }

    navToggle.setAttribute('aria-expanded', String(isOpen));
}

function closeNavigation() {
    setNavigationOpen(false);
}

if (navShell && navToggle) {
    navToggle.setAttribute('aria-expanded', String(isNavigationOpen()));

    navToggle.addEventListener('click', () => {
        setNavigationOpen(!isNavigationOpen());
    });

    navBackdrop?.addEventListener('click', closeNavigation);

    navShell.querySelectorAll('[data-group-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!isExpanded));
        });
    });

    navShell.querySelectorAll('#sidebar a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 1023px)').matches) {
                closeNavigation();
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNavigation();
        }
    });

    window.addEventListener('resize', () => {
        navShell.dataset.nav = 'closed';
        navToggle.setAttribute('aria-expanded', String(isNavigationOpen()));
    });
}

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const dismissButton = event.target.closest('[data-dismiss-alert]');
    if (dismissButton) {
        dismissButton.closest('[role="alert"]')?.remove();
        return;
    }

    const openButton = event.target.closest('[data-modal-open]');
    if (openButton) {
        const dialog = document.getElementById(openButton.getAttribute('data-modal-open'));
        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }

        return;
    }

    const closeButton = event.target.closest('[data-modal-close]');
    if (closeButton) {
        closeButton.closest('dialog[data-ui-modal]')?.close();
        return;
    }

    if (event.target instanceof HTMLDialogElement && event.target.matches('[data-ui-modal]')) {
        event.target.close();
    }
});
