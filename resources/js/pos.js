const pos = document.querySelector('[data-pos]');

if (pos) {
    const storageKey = `kasirpos:cart:${pos.dataset.userId}`;
    const catalogButtons = document.querySelectorAll('[data-add-to-cart]');
    const cartList = document.querySelector('[data-cart-list]');
    const cartEmpty = document.querySelector('[data-cart-empty]');
    const cartCount = document.querySelector('[data-cart-count]');
    const subtotalDisplay = document.querySelector('[data-cart-subtotal]');
    const totalDisplay = document.querySelector('[data-cart-total]');
    const checkoutButton = document.querySelector('[data-checkout-open]');
    const clearButton = document.querySelector('[data-cart-clear]');
    const dialog = document.querySelector('[data-checkout-dialog]');
    const checkoutForm = document.querySelector('[data-checkout-form]');
    const paidAmountInput = document.querySelector('[data-paid-amount]');
    const checkoutTotal = document.querySelector('[data-checkout-total]');
    const checkoutChange = document.querySelector('[data-checkout-change]');
    const paymentError = document.querySelector('[data-payment-error]');
    const orderItems = document.querySelector('[data-order-items]');
    const idempotencyInput = document.querySelector('[data-idempotency-key]');
    const submitButton = document.querySelector('[data-checkout-submit]');
    const clientError = document.querySelector('[data-pos-client-error]');
    const maxAmountMinorUnits = 999999999999;
    let storageWarning = '';

    function showClientError(message) {
        const visibleMessage = storageWarning || message;
        clientError.textContent = visibleMessage;
        clientError.hidden = !visibleMessage;
    }

    function createUuid() {
        if (typeof crypto.randomUUID === 'function') {
            return crypto.randomUUID();
        }

        const bytes = crypto.getRandomValues(new Uint8Array(16));
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        const hex = Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');

        return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
    }

    function parseMinorUnits(value) {
        const amount = String(value);
        if (!/^\d{1,10}(?:\.\d{1,2})?$/.test(amount)) {
            return null;
        }

        const [whole, fraction = ''] = amount.split('.');
        const minorUnits = (Number(whole) * 100) + Number(fraction.padEnd(2, '0'));

        return Number.isSafeInteger(minorUnits) && minorUnits <= maxAmountMinorUnits
            ? minorUnits
            : null;
    }

    function formatCurrency(minorUnits) {
        const whole = Math.floor(minorUnits / 100).toLocaleString('id-ID');
        const fraction = String(minorUnits % 100).padStart(2, '0');

        return `Rp ${whole}${fraction === '00' ? '' : `,${fraction}`}`;
    }

    function amountForInput(minorUnits) {
        return `${Math.floor(minorUnits / 100)}.${String(minorUnits % 100).padStart(2, '0')}`;
    }

    function emptyBasket(key = pos.dataset.initialKey) {
        return { key, items: {} };
    }

    function readBasket() {
        let stored;

        try {
            stored = localStorage.getItem(storageKey);
        } catch {
            storageWarning = 'Browser tidak mengizinkan penyimpanan keranjang. Jangan tutup atau muat ulang halaman sebelum transaksi selesai.';
            showClientError('');
            return emptyBasket();
        }

        if (!stored) {
            return emptyBasket();
        }

        try {
            const parsed = JSON.parse(stored);
            const validKey = typeof parsed.key === 'string'
                && /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i.test(parsed.key);
            const validItems = parsed.items && typeof parsed.items === 'object' && !Array.isArray(parsed.items);

            if (!validKey || !validItems) {
                throw new Error('Format keranjang tidak valid.');
            }

            const items = {};
            for (const [id, item] of Object.entries(parsed.items)) {
                const price = parseMinorUnits(item.price);
                const stock = Number(item.stock);
                const quantity = Number(item.quantity);

                if (
                    !/^\d+$/.test(id)
                    || typeof item.name !== 'string'
                    || price === null
                    || !Number.isSafeInteger(stock)
                    || stock < 0
                    || !Number.isSafeInteger(quantity)
                    || quantity < 1
                ) {
                    throw new Error('Isi keranjang tidak valid.');
                }

                items[id] = {
                    id,
                    name: item.name,
                    price: amountForInput(price),
                    stock,
                    unit: typeof item.unit === 'string' ? item.unit : 'pcs',
                    photo: typeof item.photo === 'string' ? item.photo : '',
                    quantity: Math.min(quantity, stock),
                };
                if (stock === 0) {
                    delete items[id];
                }
            }

            return { key: parsed.key, items };
        } catch {
            storageWarning = 'Data keranjang tersimpan tidak dapat dibaca; keranjang lokal yang rusak telah dibersihkan.';
            try {
                localStorage.removeItem(storageKey);
            } catch {
                storageWarning = 'Data keranjang rusak dan browser tidak mengizinkan penghapusannya. Kosongkan data situs sebelum melanjutkan.';
            }
            showClientError('');
            return emptyBasket();
        }
    }

    let basket = readBasket();

    if (pos.dataset.completedKey && basket.key === pos.dataset.completedKey) {
        basket = emptyBasket();
        try {
            localStorage.removeItem(storageKey);
        } catch {
            storageWarning = 'Transaksi berhasil, tetapi keranjang tersimpan tidak dapat dibersihkan dari browser.';
            showClientError('');
        }
    }

    function saveBasket() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(basket));
        } catch {
            storageWarning = 'Keranjang tidak dapat disimpan di browser. Jangan muat ulang halaman sebelum transaksi selesai.';
            showClientError('');
        }
    }

    function basketEntries() {
        return Object.values(basket.items);
    }

    function basketTotal() {
        let total = 0;

        for (const item of basketEntries()) {
            const price = parseMinorUnits(item.price);
            const itemTotal = price * item.quantity;

            if (!Number.isSafeInteger(itemTotal) || itemTotal > maxAmountMinorUnits - total) {
                return null;
            }

            total += itemTotal;
        }

        return total;
    }

    function makeCartButton(label, action, productId, className, disabled = false) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.dataset.cartAction = action;
        button.dataset.productId = productId;
        button.className = className;
        button.disabled = disabled;
        return button;
    }

    function renderBasket() {
        const items = basketEntries();
        const total = basketTotal();
        const quantity = items.reduce((sum, item) => sum + item.quantity, 0);

        cartList.replaceChildren();
        cartEmpty.hidden = items.length > 0;
        cartList.hidden = items.length === 0;
        cartCount.textContent = `${quantity} item`;
        subtotalDisplay.textContent = total === null ? 'Nominal melebihi batas' : formatCurrency(total);
        totalDisplay.textContent = total === null ? '—' : formatCurrency(total);
        checkoutButton.disabled = items.length === 0 || total === null;
        clearButton.disabled = items.length === 0;

        for (const item of items) {
            const line = document.createElement('div');
            line.className = 'flex gap-3 rounded-xl border border-[#eee7dc] p-3';

            if (item.photo) {
                const image = document.createElement('img');
                image.src = item.photo;
                image.alt = '';
                image.className = 'size-14 shrink-0 rounded-lg object-cover';
                line.append(image);
            }

            const content = document.createElement('div');
            content.className = 'min-w-0 flex-1';

            const heading = document.createElement('div');
            heading.className = 'flex items-start justify-between gap-2';

            const name = document.createElement('p');
            name.className = 'line-clamp-2 text-sm font-bold text-deep-burgundy';
            name.textContent = item.name;

            const remove = makeCartButton('Hapus', 'remove', item.id, 'shrink-0 text-xs font-semibold text-red-700 underline');
            remove.setAttribute('aria-label', `Hapus ${item.name} dari keranjang`);
            heading.append(name, remove);

            const price = document.createElement('p');
            price.className = 'mt-1 text-xs text-gray-500';
            price.textContent = `${formatCurrency(parseMinorUnits(item.price))} / ${item.unit}`;

            const lineTotal = document.createElement('p');
            lineTotal.className = 'mt-1 text-sm font-bold text-deep-burgundy';
            const lineSubtotal = parseMinorUnits(item.price) * item.quantity;
            lineTotal.textContent = Number.isSafeInteger(lineSubtotal) && lineSubtotal <= maxAmountMinorUnits
                ? formatCurrency(lineSubtotal)
                : 'Subtotal melebihi batas';

            const controls = document.createElement('div');
            controls.className = 'mt-2 flex items-center gap-2';
            controls.append(
                makeCartButton('−', 'decrease', item.id, 'grid size-9 place-items-center rounded-lg border border-[#dfd4c5] text-lg font-bold', item.quantity <= 1),
            );

            const itemQuantity = document.createElement('input');
            itemQuantity.type = 'number';
            itemQuantity.min = '1';
            itemQuantity.max = String(item.stock);
            itemQuantity.step = '1';
            itemQuantity.inputMode = 'numeric';
            itemQuantity.required = true;
            itemQuantity.value = String(item.quantity);
            itemQuantity.dataset.cartQuantity = item.id;
            itemQuantity.setAttribute('aria-label', `Jumlah ${item.name}`);
            itemQuantity.setAttribute('aria-invalid', 'false');
            itemQuantity.className = 'h-9 w-16 rounded-lg border border-[#dfd4c5] text-center text-sm font-bold focus:border-terracotta focus:outline-none focus:ring-2 focus:ring-terracotta/20';
            controls.append(itemQuantity);
            controls.append(
                makeCartButton('+', 'increase', item.id, 'grid size-9 place-items-center rounded-lg border border-[#dfd4c5] text-lg font-bold', item.quantity >= item.stock),
            );

            content.append(heading, price, lineTotal, controls);
            line.append(content);
            cartList.append(line);
        }

        const amountError = total === null
            ? 'Total keranjang melebihi batas nominal transaksi.'
            : '';
        showClientError(amountError);
    }

    function updateItemQuantity(item, quantity) {
        if (quantity <= 0) {
            delete basket.items[item.id];
            if (basketEntries().length === 0) {
                basket.key = createUuid();
            }
            return;
        }

        item.quantity = Math.min(quantity, item.stock);
    }

    catalogButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.productId;
            const stock = Number(button.dataset.productStock);
            const existing = basket.items[id];
            basket.key = createUuid();

            if (existing) {
                existing.stock = stock;
                existing.name = button.dataset.productName;
                existing.price = button.dataset.productPrice;
                existing.unit = button.dataset.productUnit;
                existing.photo = button.dataset.productPhoto;
                updateItemQuantity(existing, existing.quantity + 1);
            } else if (stock > 0) {
                basket.items[id] = {
                    id,
                    name: button.dataset.productName,
                    price: button.dataset.productPrice,
                    stock,
                    unit: button.dataset.productUnit,
                    photo: button.dataset.productPhoto,
                    quantity: 1,
                };
            }

            saveBasket();
            renderBasket();
        });
    });

    cartList.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest('[data-cart-action]');
        if (!button) {
            return;
        }

        const item = basket.items[button.dataset.productId];
        if (!item) {
            return;
        }

        basket.key = createUuid();

        if (button.dataset.cartAction === 'remove') {
            updateItemQuantity(item, 0);
        } else if (button.dataset.cartAction === 'decrease') {
            updateItemQuantity(item, item.quantity - 1);
        } else if (button.dataset.cartAction === 'increase') {
            updateItemQuantity(item, item.quantity + 1);
        }

        saveBasket();
        renderBasket();
    });

    cartList.addEventListener('input', (event) => {
        if (!(event.target instanceof HTMLInputElement) || !event.target.matches('[data-cart-quantity]')) {
            return;
        }

        const item = basket.items[event.target.dataset.cartQuantity];
        const quantity = event.target.valueAsNumber;
        const valid = item
            && Number.isSafeInteger(quantity)
            && quantity >= 1
            && quantity <= item.stock;

        event.target.setAttribute('aria-invalid', String(!valid));
        showClientError(valid ? '' : `Jumlah ${item?.name ?? 'produk'} harus antara 1 dan stok tersedia (${item?.stock ?? 0}).`);
    });

    cartList.addEventListener('change', (event) => {
        if (!(event.target instanceof HTMLInputElement) || !event.target.matches('[data-cart-quantity]')) {
            return;
        }

        const item = basket.items[event.target.dataset.cartQuantity];
        const quantity = event.target.valueAsNumber;

        if (
            !item
            || !Number.isSafeInteger(quantity)
            || quantity < 1
            || quantity > item.stock
        ) {
            event.target.value = String(item?.quantity ?? 1);
            event.target.setAttribute('aria-invalid', 'true');
            showClientError(`Jumlah ${item?.name ?? 'produk'} harus antara 1 dan stok tersedia (${item?.stock ?? 0}).`);
            return;
        }

        if (quantity !== item.quantity) {
            basket.key = createUuid();
            item.quantity = quantity;
            saveBasket();
            renderBasket();
        }
    });

    clearButton.addEventListener('click', () => {
        basket = emptyBasket(createUuid());
        saveBasket();
        renderBasket();
    });

    function updatePaymentChange() {
        const total = basketTotal();
        const paidAmount = parseMinorUnits(paidAmountInput.value);
        const shortfall = total !== null && paidAmount !== null && paidAmount < total
            ? total - paidAmount
            : null;

        checkoutChange.textContent = total === null || paidAmount === null || paidAmount < total
            ? '—'
            : formatCurrency(paidAmount - total);

        if (total === null || paidAmount === null) {
            paymentError.textContent = 'Masukkan nominal dengan maksimal dua angka desimal.';
            paymentError.hidden = false;
        } else if (shortfall !== null) {
            paymentError.textContent = `Uang kurang ${formatCurrency(shortfall)}.`;
            paymentError.hidden = false;
        } else {
            paymentError.textContent = '';
            paymentError.hidden = true;
        }
    }

    checkoutButton.addEventListener('click', () => {
        const total = basketTotal();
        if (total === null || basketEntries().length === 0) {
            return;
        }

        checkoutTotal.textContent = formatCurrency(total);
        checkoutChange.textContent = 'Rp 0';
        paidAmountInput.value = amountForInput(total);
        idempotencyInput.value = basket.key;
        paymentError.hidden = true;
        dialog.showModal();
        paidAmountInput.focus();
        paidAmountInput.select();
    });

    paidAmountInput.addEventListener('input', updatePaymentChange);

    document.querySelectorAll('[data-checkout-close]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    checkoutForm.addEventListener('submit', (event) => {
        const total = basketTotal();
        const paidAmount = parseMinorUnits(paidAmountInput.value);

        if (total === null || basketEntries().length === 0 || paidAmount === null || paidAmount < total) {
            event.preventDefault();
            updatePaymentChange();
            return;
        }

        orderItems.replaceChildren();
        basketEntries().forEach((item, index) => {
            const productId = document.createElement('input');
            productId.type = 'hidden';
            productId.name = `items[${index}][product_id]`;
            productId.value = item.id;

            const quantity = document.createElement('input');
            quantity.type = 'hidden';
            quantity.name = `items[${index}][quantity]`;
            quantity.value = String(item.quantity);

            orderItems.append(productId, quantity);
        });

        idempotencyInput.value = basket.key;
        submitButton.disabled = true;
        submitButton.textContent = 'Memproses transaksi…';
    });

    renderBasket();
}
