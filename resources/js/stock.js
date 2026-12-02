const stockPage = document.querySelector('[data-stock-page]');

if (stockPage) {
    const forms = Array.from(document.querySelectorAll('[data-stock-action-form]'));

    function setProduct(form, productId) {
        const select = form.querySelector('[data-stock-product-select]');
        if (!(select instanceof HTMLSelectElement)) {
            return;
        }

        select.value = productId;
        if (select.value) {
            form.action = form.dataset.actionTemplate.replace('__PRODUCT__', encodeURIComponent(select.value));
        }
    }

    forms.forEach((form) => {
        const select = form.querySelector('[data-stock-product-select]');
        if (!(select instanceof HTMLSelectElement)) {
            return;
        }

        select.addEventListener('change', () => setProduct(form, select.value));
        if (select.value) {
            setProduct(form, select.value);
        }
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest('[data-stock-product][data-modal-open]');
        if (!button) {
            return;
        }

        const modalId = button.getAttribute('data-modal-open');
        const form = document.getElementById(modalId)?.querySelector('[data-stock-action-form]');
        if (form instanceof HTMLFormElement) {
            setProduct(form, button.dataset.stockProduct);
        }
    }, true);

    const errorModal = stockPage.dataset.errorModal;
    if (errorModal) {
        const modal = document.getElementById(errorModal);
        if (modal instanceof HTMLDialogElement && !modal.open) {
            modal.showModal();
        }
    }
}
