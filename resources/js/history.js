document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const printButton = event.target.closest('[data-print-receipt]');
    if (!(printButton instanceof HTMLButtonElement)) {
        return;
    }

    const dialog = printButton.closest('dialog');
    const receipt = dialog?.querySelector('.receipt-print');
    if (!(receipt instanceof HTMLElement)) {
        return;
    }

    receipt.dataset.printing = 'true';
    window.addEventListener('afterprint', () => {
        delete receipt.dataset.printing;
    }, { once: true });
    window.print();
});
