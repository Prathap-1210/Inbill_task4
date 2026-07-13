document.addEventListener('DOMContentLoaded', function () {
    const productSearch = document.getElementById('productSearch');
    const productList = document.getElementById('productList');
    const billingCart = document.getElementById('billingCart');
    const discountInput = document.getElementById('discount');
    const paymentMethodSelect = document.getElementById('paymentMethod');
    const amountReceivedInput = document.getElementById('amountReceived');
    const subtotalAmount = document.getElementById('subtotalAmount');
    const gstAmount = document.getElementById('gstAmount');
    const balanceAmount = document.getElementById('balanceAmount');
    const grandTotal = document.getElementById('grandTotal');
    const clearBillButton = document.getElementById('clearBill');
    const completeSaleButton = document.getElementById('completeSale');
    const toastContainer = document.getElementById('toastContainer');

    let products = [];
    let cart = [];
    const gstPercent = 0.18;

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toastContainer.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    async function loadProducts() {
        try {
            const response = await fetch('../../backend/cashier/billing.php');
            const result = await response.json();
            if (result.success) {
                products = result.data?.products || [];
                renderProducts();
            } else {
                productList.innerHTML = '<div class="ib-empty-state"><h3>Unable to load products</h3></div>';
            }
        } catch (error) {
            productList.innerHTML = '<div class="ib-empty-state"><h3>Unable to load products</h3></div>';
        }
    }

    function renderProducts() {
        const query = (productSearch?.value || '').trim().toLowerCase();
        const filtered = products.filter(product => {
            const haystack = `${product.product_name || ''} ${product.barcode || ''}`.toLowerCase();
            return haystack.includes(query);
        });

        if (!filtered.length) {
            productList.innerHTML = '<div class="ib-empty-state"><h3>No matching products</h3><p>Try another search term.</p></div>';
            return;
        }

        productList.innerHTML = filtered.map(product => `
            <div class="ib-product-card">
                <div>
                    <h3>${product.product_name || 'Unnamed product'}</h3>
                    <p>${product.barcode || '—'}</p>
                </div>
                <div class="ib-product-meta">
                    <strong>₹${Number(product.selling_price || 0).toFixed(2)}</strong>
                    <span>Stock ${product.stock || 0}</span>
                    <button type="button" class="ib-primary-btn add-product" data-id="${product.product_id}" data-name="${(product.product_name || '').replace(/"/g, '&quot;')}" data-price="${product.selling_price || 0}" data-stock="${product.stock || 0}">Add</button>
                </div>
            </div>
        `).join('');
    }

    function renderCart() {
        if (!cart.length) {
            billingCart.innerHTML = '<tr><td colspan="4"><div class="ib-empty-state"><h3>No items</h3><p>Add items to build the sale.</p></div></td></tr>';
            updateTotals();
            return;
        }

        billingCart.innerHTML = cart.map(item => `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>
                    <div class="ib-qty-control">
                        <button type="button" class="ib-qty-btn" data-action="decrease" data-id="${item.id}">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" class="ib-qty-btn" data-action="increase" data-id="${item.id}">+</button>
                    </div>
                </td>
                <td>₹${Number(item.price).toFixed(2)}</td>
                <td>₹${Number(item.price * item.quantity).toFixed(2)}</td>
            </tr>
        `).join('');
        updateTotals();
    }

    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = Number(discountInput?.value || 0);
        const tax = subtotal * gstPercent;
        const grand = Math.max(0, subtotal + tax - discount);
        const received = Number(amountReceivedInput?.value || 0);
        const balance = received - grand;

        subtotalAmount.textContent = `₹${subtotal.toFixed(2)}`;
        gstAmount.textContent = `₹${tax.toFixed(2)}`;
        grandTotal.textContent = `₹${grand.toFixed(2)}`;
        balanceAmount.textContent = `₹${balance.toFixed(2)}`;
    }

    function addToCart(product) {
        const existing = cart.find(item => String(item.id) === String(product.id));
        if (existing) {
            if (existing.quantity >= product.stock) {
                showToast('Maximum stock reached', 'warning');
                return;
            }
            existing.quantity += 1;
        } else {
            cart.push({ id: product.id, name: product.name, price: Number(product.price), stock: Number(product.stock), quantity: 1 });
        }
        renderCart();
        showToast(`${product.name} added to bill`, 'success');
    }

    async function completeSale() {
        if (!cart.length) {
            showToast('Add at least one item to the bill', 'warning');
            return;
        }

        const payload = {
            payment_method: paymentMethodSelect?.value || 'Cash',
            discount: Number(discountInput?.value || 0),
            gst: Number((cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * gstPercent).toFixed(2)),
            amount_received: Number(amountReceivedInput?.value || 0),
            notes: 'Cashier POS sale',
            items: cart.map(item => ({ id: item.id, quantity: item.quantity }))
        };

        try {
            const response = await fetch('../../backend/billing/create_bill.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message || 'Sale completed', 'success');
                cart = [];
                renderCart();
                if (amountReceivedInput) amountReceivedInput.value = '';
                if (discountInput) discountInput.value = '0';
                if (paymentMethodSelect) paymentMethodSelect.value = 'Cash';
            } else {
                showToast(result.message || 'Unable to complete sale', 'error');
            }
        } catch (error) {
            showToast('Unable to complete sale', 'error');
        }
    }

    productSearch?.addEventListener('input', renderProducts);
    clearBillButton?.addEventListener('click', () => {
        cart = [];
        renderCart();
        showToast('Bill cleared', 'info');
    });
    completeSaleButton?.addEventListener('click', completeSale);
    [discountInput, amountReceivedInput].forEach(input => input?.addEventListener('input', updateTotals));

    productList?.addEventListener('click', function (event) {
        const button = event.target.closest('.add-product');
        if (!button) return;
        addToCart({
            id: button.dataset.id,
            name: button.dataset.name,
            price: Number(button.dataset.price || 0),
            stock: Number(button.dataset.stock || 0)
        });
    });

    billingCart?.addEventListener('click', function (event) {
        const button = event.target.closest('.ib-qty-btn');
        if (!button) return;
        const id = button.dataset.id;
        const action = button.dataset.action;
        const item = cart.find(entry => String(entry.id) === String(id));
        if (!item) return;
        if (action === 'increase') {
            if (item.quantity >= item.stock) {
                showToast('Maximum stock reached', 'warning');
                return;
            }
            item.quantity += 1;
        } else if (action === 'decrease') {
            item.quantity -= 1;
            if (item.quantity <= 0) {
                cart = cart.filter(entry => String(entry.id) !== String(id));
            }
        }
        renderCart();
    });

    loadProducts();
    renderCart();
    updateTotals();
});