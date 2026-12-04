import './bootstrap';
import './history';
import './stock';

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

const categoryPage = document.querySelector('[data-category-page]');

if (categoryPage) {
    const editDialog = document.querySelector('#category-edit-modal');
    const editForm = document.querySelector('[data-category-edit-form]');
    const detailDialog = document.querySelector('#category-detail-modal');
    const deleteDialog = document.querySelector('#category-delete-modal');
    const deleteForm = document.querySelector('[data-category-delete-form]');

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const editButton = event.target.closest('[data-category-edit]');
        if (editButton && editDialog instanceof HTMLDialogElement && editForm) {
            editForm.action = editButton.dataset.categoryUrl;
            editForm.elements.namedItem('category_id').value = editButton.dataset.categoryId;

            if (categoryPage.dataset.formContext !== 'edit') {
                document.querySelector('#edit-name').value = editButton.dataset.categoryName;
                document.querySelector('#edit-description').value = editButton.dataset.categoryDescription;
                document.querySelector('#edit-status').value = editButton.dataset.categoryActive;
            }

            editDialog.showModal();
            return;
        }

        const detailButton = event.target.closest('[data-category-show]');
        if (detailButton && detailDialog instanceof HTMLDialogElement) {
            document.querySelector('[data-category-detail-name]').textContent = detailButton.dataset.categoryName;
            document.querySelector('[data-category-detail-description]').textContent = detailButton.dataset.categoryDescription || 'Tanpa deskripsi';
            document.querySelector('[data-category-detail-status]').textContent = detailButton.dataset.categoryStatus;
            document.querySelector('[data-category-detail-created]').textContent = detailButton.dataset.categoryCreated;
            detailDialog.showModal();
            return;
        }

        const deleteButton = event.target.closest('[data-category-delete]');
        if (deleteButton && deleteDialog instanceof HTMLDialogElement && deleteForm) {
            deleteForm.action = deleteButton.dataset.categoryUrl;
            document.querySelector('[data-category-delete-name]').textContent = deleteButton.dataset.categoryName;
            deleteDialog.showModal();
        }
    });

    if (categoryPage.dataset.formContext === 'create') {
        document.querySelector('#category-create-modal')?.showModal();
    }

    if (categoryPage.dataset.formContext === 'edit') {
        const categoryId = categoryPage.dataset.categoryId;
        const editButton = Array.from(document.querySelectorAll('[data-category-edit]'))
            .find((button) => button.dataset.categoryId === categoryId);

        if (editButton && editDialog instanceof HTMLDialogElement && editForm) {
            editForm.action = editButton.dataset.categoryUrl;
            editDialog.showModal();
        }
    }
}

const productPage = document.querySelector('[data-product-page]');

if (productPage) {
    const editDialog = document.querySelector('#product-edit-modal');
    const editForm = document.querySelector('[data-product-edit-form]');
    const detailDialog = document.querySelector('#product-detail-modal');
    const deleteDialog = document.querySelector('#product-delete-modal');
    const deleteForm = document.querySelector('[data-product-delete-form]');

    function populateProductEdit(button) {
        editForm.action = button.dataset.productUrl;
        editForm.elements.namedItem('product_id').value = button.dataset.productId;
        document.querySelector('#edit-name').value = button.dataset.productName;
        document.querySelector('#edit-category').value = button.dataset.productCategoryId;
        document.querySelector('#edit-description').value = button.dataset.productDescription || '';
        document.querySelector('#edit-cost').value = button.dataset.productCost || '';
        document.querySelector('#edit-selling').value = button.dataset.productPrice;
        document.querySelector('#edit-stock').value = button.dataset.productStock;
        document.querySelector('#edit-minimum-stock').value = button.dataset.productMinimumStock;
        document.querySelector('#edit-unit').value = button.dataset.productUnit;
        document.querySelector('#edit-status').value = button.dataset.productActive;
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const editButton = event.target.closest('[data-product-edit]');
        if (editButton && editDialog instanceof HTMLDialogElement && editForm) {
            populateProductEdit(editButton);
            editDialog.showModal();
            return;
        }

        const detailButton = event.target.closest('[data-product-show]');
        if (detailButton && detailDialog instanceof HTMLDialogElement) {
            document.querySelector('[data-product-detail-name]').textContent = detailButton.dataset.productName;
            document.querySelector('[data-product-detail-category]').textContent = detailButton.dataset.productCategory || 'Tanpa kategori';
            document.querySelector('[data-product-detail-price]').textContent = `Rp ${detailButton.dataset.productPrice}`;
            document.querySelector('[data-product-detail-stock]').textContent = detailButton.dataset.productStock;
            document.querySelector('[data-product-detail-minimum-stock]').textContent = detailButton.dataset.productMinimumStock;
            document.querySelector('[data-product-detail-stock-status]').textContent = detailButton.dataset.productStockStatus;
            document.querySelector('[data-product-detail-status]').textContent = detailButton.dataset.productStatus;
            document.querySelector('[data-product-detail-description]').textContent = detailButton.dataset.productDescription || 'Tidak ada deskripsi.';
            document.querySelector('[data-product-detail-created]').textContent = detailButton.dataset.productCreated || '—';

            const photo = document.querySelector('[data-product-detail-photo]');
            const placeholder = document.querySelector('[data-product-detail-placeholder]');
            if (detailButton.dataset.productPhoto) {
                photo.src = detailButton.dataset.productPhoto;
                photo.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                photo.removeAttribute('src');
                photo.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            detailDialog.showModal();
            return;
        }

        const deleteButton = event.target.closest('[data-product-delete]');
        if (deleteButton && deleteDialog instanceof HTMLDialogElement && deleteForm) {
            deleteForm.action = deleteButton.dataset.productUrl;
            document.querySelector('[data-product-delete-name]').textContent = deleteButton.dataset.productName;
            deleteDialog.showModal();
        }
    });

    if (productPage.dataset.formContext === 'create') {
        document.querySelector('#product-create-modal')?.showModal();
    }

    if (productPage.dataset.formContext === 'edit') {
        const productId = productPage.dataset.productId;
        const editButton = Array.from(document.querySelectorAll('[data-product-edit]'))
            .find((button) => button.dataset.productId === productId);

        if (editButton && editDialog instanceof HTMLDialogElement && editForm) {
            editForm.action = editButton.dataset.productUrl;
            editDialog.showModal();
        }
    }
}

const passwordToggle = document.querySelector('[data-toggle-password]');
const passwordInput = document.querySelector('#password');

if (passwordToggle && passwordInput) {
    const eyeIcon = document.querySelector('#eyeIcon');
    const eyeOffIcon = document.querySelector('#eyeOffIcon');

    passwordToggle.addEventListener('click', () => {
        const showPassword = passwordInput.type === 'password';

        passwordInput.type = showPassword ? 'text' : 'password';
        passwordToggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
        eyeIcon?.classList.toggle('hidden', !showPassword);
        eyeOffIcon?.classList.toggle('hidden', showPassword);
    });
}

const loginForm = document.querySelector('[data-login-form]');

if (loginForm) {
    loginForm.addEventListener('submit', () => {
        const submitButton = loginForm.querySelector('[data-login-submit]');
        if (!submitButton) {
            return;
        }

        submitButton.disabled = true;
        submitButton.querySelector('[data-login-submit-text]').textContent = 'Memproses...';
        submitButton.querySelector('#btnArrow').classList.add('hidden');
        submitButton.querySelector('#btnSpinner').classList.remove('hidden');
    });
}
