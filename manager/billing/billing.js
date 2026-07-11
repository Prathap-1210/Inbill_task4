"use strict";

/* ==========================================================
   InBill - Billing frontend
   Handles cart actions, invoice preview, payments, and modal buttons
========================================================== */

const UI = {
    barcodeSearch: document.getElementById('barcodeSearch'),
    productSearch: document.getElementById('productSearch'),
    billingCart: document.getElementById('billingCart'),
    subtotalAmount: document.getElementById('subtotalAmount'),
    gstAmount: document.getElementById('gstAmount'),
    grandTotal: document.getElementById('grandTotal'),
    discount: document.getElementById('discount'),
    paymentMethod: document.getElementById('paymentMethod'),
    amountReceived: document.getElementById('amountReceived'),
    balanceAmount: document.getElementById('balanceAmount'),
    billNotes: document.getElementById('billNotes'),
    completeSale: document.getElementById('completeSale'),
    clearBill: document.getElementById('clearBill'),
    holdBill: document.getElementById('holdBill'),
    previewInvoice: document.getElementById('previewInvoice'),
    downloadInvoice: document.getElementById('downloadInvoice'),
    invoicePreviewModal: document.getElementById('invoicePreviewModal'),
    invoicePreviewContent: document.getElementById('invoicePreviewContent'),
    printInvoice: document.getElementById('printInvoice'),
    closeInvoice: document.getElementById('closeInvoice'),
    closeInvoicePreview: document.getElementById('closeInvoicePreview'),
    paymentSuccessModal: document.getElementById('paymentSuccessModal'),
    newInvoiceBtn: document.getElementById('newInvoiceBtn'),
    successPrintBtn: document.getElementById('successPrintBtn'),
    loadingOverlay: document.getElementById('loadingOverlay'),
    toastContainer: document.getElementById('toastContainer'),
    floatingCheckoutButton: document.getElementById('floatingCheckoutButton'),
    floatingScannerButton: document.getElementById('floatingScannerButton'),
    barcodeScannerModal: document.getElementById('barcodeScannerModal'),
    closeBarcodeScanner: document.getElementById('closeBarcodeScanner'),
    refreshBilling: document.getElementById('refreshBilling'),
    newBillBtn: document.getElementById('newBillBtn'),
    refreshTransactions: document.getElementById('refreshTransactions'),
    themeButton: document.getElementById('themeBtn'),
    notificationButton: document.getElementById('notificationBtn')
};

const Billing = {
    cart: [],
    gstPercentage: 18,
    lastInvoice: null,
    lastInvoiceHtml: '',

    init() {
        this.bindButtons();
        this.bindProductButtons();
        this.bindInputs();
        this.loadRecentBills();
        this.renderCart();
        this.setThemeState();
    },

    bindButtons() {
        if (UI.clearBill) UI.clearBill.addEventListener('click', (event) => {
            event.preventDefault();
            this.clearCart();
        });
        if (UI.completeSale) UI.completeSale.addEventListener('click', (event) => {
            event.preventDefault();
            this.completeSale();
        });
        if (UI.previewInvoice) UI.previewInvoice.addEventListener('click', (event) => {
            event.preventDefault();
            this.previewInvoice();
        });
        if (UI.newBillBtn) UI.newBillBtn.addEventListener('click', (event) => {
            event.preventDefault();
            this.resetBill();
        });
        if (UI.refreshBilling) UI.refreshBilling.addEventListener('click', (event) => {
            event.preventDefault();
            location.reload();
        });
        if (UI.refreshTransactions) UI.refreshTransactions.addEventListener('click', (event) => {
            event.preventDefault();
            this.loadRecentBills(true);
        });
        if (UI.floatingCheckoutButton) UI.floatingCheckoutButton.addEventListener('click', (event) => {
            event.preventDefault();
            this.completeSale();
        });
        if (UI.floatingScannerButton) UI.floatingScannerButton.addEventListener('click', (event) => {
            event.preventDefault();
            this.openModal(UI.barcodeScannerModal);
        });
        if (UI.closeBarcodeScanner) UI.closeBarcodeScanner.addEventListener('click', () => this.closeModal(UI.barcodeScannerModal));
        if (UI.holdBill) UI.holdBill.addEventListener('click', (event) => {
            event.preventDefault();
            this.holdCurrentBill();
        });
        if (UI.downloadInvoice) UI.downloadInvoice.addEventListener('click', (event) => {
            event.preventDefault();
            this.downloadInvoice();
        });
        if (UI.printInvoice) UI.printInvoice.addEventListener('click', (event) => {
            event.preventDefault();
            this.printInvoice();
        });
        if (UI.closeInvoice) UI.closeInvoice.addEventListener('click', () => this.closeModal(UI.invoicePreviewModal));
        if (UI.closeInvoicePreview) UI.closeInvoicePreview.addEventListener('click', () => this.closeModal(UI.invoicePreviewModal));
        if (UI.newInvoiceBtn) UI.newInvoiceBtn.addEventListener('click', () => {
            this.closeModal(UI.paymentSuccessModal);
            this.resetBill();
        });
        if (UI.successPrintBtn) UI.successPrintBtn.addEventListener('click', () => this.printInvoice());
        if (UI.themeButton) UI.themeButton.addEventListener('click', () => this.toggleTheme());
        if (UI.notificationButton) UI.notificationButton.addEventListener('click', () => this.toast('No new notifications', 'info'));
    },

    bindProductButtons() {
        document.addEventListener('click', (event) => {
            const add = event.target.closest('.ib-add-product');
            if (add) {
                const id = add.dataset.id;
                const name = add.dataset.name || add.getAttribute('data-name') || add.title || 'Unknown';
                const price = parseFloat(add.dataset.price) || parseFloat(add.getAttribute('data-price')) || 0;
                const stock = parseInt(add.dataset.stock) || parseInt(add.getAttribute('data-stock')) || 0;
                this.addProduct({ id, name, price, stock });
                return;
            }

            const inc = event.target.closest('.ib-increase');
            if (inc) { this.changeQuantity(inc.dataset.id, 1); return; }

            const dec = event.target.closest('.ib-decrease');
            if (dec) { this.changeQuantity(dec.dataset.id, -1); return; }

            const remove = event.target.closest('.ib-remove-item');
            if (remove) { this.removeItem(remove.dataset.id); return; }

            const viewBill = event.target.closest('.ib-view-bill');
            if (viewBill) { this.openStoredInvoice(viewBill.dataset.id); return; }
        });
    },

    bindInputs() {
        if (UI.productSearch) UI.productSearch.addEventListener('input', () => this.filterProducts());
        if (UI.barcodeSearch) UI.barcodeSearch.addEventListener('input', () => this.filterProducts());
        if (UI.discount) UI.discount.addEventListener('input', () => this.calculateTotals());
        if (UI.amountReceived) UI.amountReceived.addEventListener('input', () => this.calculateBalance());
    },

    filterProducts() {
        const query = (UI.productSearch?.value || UI.barcodeSearch?.value || '').trim().toLowerCase();
        document.querySelectorAll('.ib-product-table tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
        });
    },

    addProduct(product) {
        const id = String(product.id);
        const price = Number(product.price) || 0;
        const stock = Number(product.stock) || 0;

        const existing = this.cart.find(item => String(item.id) === id);
        if (existing) {
            if (existing.quantity >= stock) {
                this.toast('Maximum stock reached', 'warning');
                return;
            }
            existing.quantity += 1;
        } else {
            this.cart.push({ id, name: product.name || 'Unnamed', price, stock, quantity: 1 });
        }

        this.renderCart();
        this.toast('Product added', 'success');
    },

    changeQuantity(id, delta) {
        const item = this.cart.find(current => String(current.id) === String(id));
        if (!item) return;
        item.quantity += delta;
        if (item.quantity < 1) {
            this.removeItem(id);
            return;
        }
        if (item.quantity > item.stock) {
            item.quantity = item.stock;
            this.toast('Maximum stock reached', 'warning');
        }
        this.renderCart();
    },

    removeItem(id) {
        this.cart = this.cart.filter(item => String(item.id) !== String(id));
        this.renderCart();
        this.toast('Item removed', 'info');
    },

    clearCart() {
        if (this.cart.length === 0) {
            this.toast('Cart is already empty', 'info');
            return;
        }
        if (!confirm('Clear current bill?')) return;
        this.resetBill();
        this.toast('Cart cleared', 'success');
    },

    resetBill() {
        this.cart = [];
        if (UI.discount) UI.discount.value = '0';
        if (UI.amountReceived) UI.amountReceived.value = '';
        if (UI.balanceAmount) UI.balanceAmount.value = '₹0.00';
        if (UI.billNotes) UI.billNotes.value = '';
        if (UI.paymentMethod) UI.paymentMethod.value = 'Cash';
        this.renderCart();
        this.closeModal(UI.invoicePreviewModal);
        this.closeModal(UI.paymentSuccessModal);
    },

    renderCart() {
        if (!UI.billingCart) return;
        UI.billingCart.innerHTML = '';
        if (this.cart.length === 0) {
            UI.billingCart.innerHTML = '<tr><td colspan="5"><div class="ib-empty-cart"><span class="material-icons">receipt_long</span><h3>No Items</h3><p>Add products to build a bill.</p></div></td></tr>';
            this.calculateTotals();
            return;
        }

        this.cart.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>${this.escapeHtml(item.name)}</strong><br><small>${item.id}</small></td>
                <td>
                    <div class="ib-qty-control">
                        <button type="button" class="ib-qty-btn ib-decrease" data-id="${item.id}">-</button>
                        <input class="ib-qty-input" data-id="${item.id}" value="${item.quantity}" readonly>
                        <button type="button" class="ib-qty-btn ib-increase" data-id="${item.id}">+</button>
                    </div>
                </td>
                <td>₹${item.price.toFixed(2)}</td>
                <td>₹${(item.price * item.quantity).toFixed(2)}</td>
                <td><button type="button" class="ib-remove-item" data-id="${item.id}"><span class="material-icons">delete</span></button></td>
            `;
            UI.billingCart.appendChild(row);
        });

        this.calculateTotals();
    },

    calculateTotals() {
        this.subtotal = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const gst = (this.subtotal * this.gstPercentage) / 100;
        const discount = parseFloat(UI.discount?.value || 0) || 0;
        this.grandTotal = Math.max(0, this.subtotal + gst - discount);

        if (UI.subtotalAmount) UI.subtotalAmount.textContent = '₹' + this.subtotal.toFixed(2);
        if (UI.gstAmount) UI.gstAmount.textContent = '₹' + gst.toFixed(2);
        if (UI.grandTotal) UI.grandTotal.textContent = '₹' + this.grandTotal.toFixed(2);

        this.calculateBalance();
    },

    calculateBalance() {
        const received = parseFloat(UI.amountReceived?.value || 0) || 0;
        const balance = received - (this.grandTotal || 0);
        if (UI.balanceAmount) UI.balanceAmount.value = '₹' + balance.toFixed(2);
    },

    previewInvoice() {
        if (!UI.invoicePreviewContent) return;
        if (this.cart.length === 0 && !this.lastInvoice) {
            this.toast('Cart is empty', 'info');
            return;
        }
        const invoiceMarkup = this.buildInvoiceMarkup(this.lastInvoice || this.createInvoiceDraft());
        this.lastInvoiceHtml = invoiceMarkup;
        UI.invoicePreviewContent.innerHTML = invoiceMarkup;
        this.openModal(UI.invoicePreviewModal);
    },

    createInvoiceDraft() {
        return {
            id: `INV-${Date.now().toString().slice(-6)}`,
            createdAt: new Date().toISOString(),
            paymentMethod: UI.paymentMethod?.value || 'Cash',
            amountReceived: parseFloat(UI.amountReceived?.value || 0) || 0,
            notes: UI.billNotes?.value || '',
            cart: this.cart,
            subtotal: this.subtotal || 0,
            gst: (this.subtotal || 0) * (this.gstPercentage / 100),
            discount: parseFloat(UI.discount?.value || 0) || 0,
            grandTotal: this.grandTotal || 0
        };
    },

    buildInvoiceMarkup(invoice) {
        const items = invoice?.cart || [];
        const subtotal = invoice?.subtotal ?? this.subtotal ?? 0;
        const gst = invoice?.gst ?? ((subtotal * this.gstPercentage) / 100);
        const discount = invoice?.discount ?? (parseFloat(UI.discount?.value || 0) || 0);
        const grandTotal = invoice?.grandTotal ?? this.grandTotal ?? 0;

        let html = '<div class="ib-invoice-header"><div class="ib-company-details"><h2>InBill</h2><p>Invoice</p></div><div class="ib-invoice-info"><h3>Receipt</h3><p>Generated on ' + new Date().toLocaleString() + '</p></div></div>';
        html += '<div class="ib-invoice-number">Invoice #' + (invoice?.id || 'Draft') + '</div>';
        html += '<table class="ib-invoice-table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>';
        items.forEach(item => {
            html += `<tr><td>${this.escapeHtml(item.name)}</td><td>${item.quantity}</td><td>₹${item.price.toFixed(2)}</td><td>₹${(item.price * item.quantity).toFixed(2)}</td></tr>`;
        });
        html += '</tbody></table><div class="ib-invoice-total"><div class="ib-summary-row"><span>Subtotal</span><strong>₹' + subtotal.toFixed(2) + '</strong></div><div class="ib-summary-row"><span>GST (' + this.gstPercentage + '%)</span><strong>₹' + gst.toFixed(2) + '</strong></div><div class="ib-summary-row"><span>Discount</span><strong>₹' + discount.toFixed(2) + '</strong></div><div class="ib-invoice-grand-total"><h3>Grand Total</h3><strong>₹' + grandTotal.toFixed(2) + '</strong></div></div>';
        return html;
    },

    printInvoice() {
        const markup = this.lastInvoiceHtml || this.buildInvoiceMarkup(this.lastInvoice || this.createInvoiceDraft());
        const printWindow = window.open('', '_blank', 'width=900,height=700');
        if (!printWindow) {
            this.toast('Popup blocked', 'warning');
            return;
        }
        printWindow.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Invoice</title><style>body{font-family:Arial,sans-serif;padding:24px;}table{width:100%;border-collapse:collapse;margin-top:16px;}th,td{padding:8px;border-bottom:1px solid #e2e8f0;text-align:left;}strong{font-weight:700;}</style></head><body>${markup}</body></html>`);
        printWindow.document.close();
        setTimeout(() => printWindow.print(), 400);
    },

    holdCurrentBill() {
        if (this.cart.length === 0) {
            this.toast('No items to hold', 'info');
            return;
        }
        const heldBills = JSON.parse(localStorage.getItem('inbill-held') || '[]');
        heldBills.push({
            id: Date.now(),
            cart: this.cart,
            subtotal: this.subtotal,
            grandTotal: this.grandTotal,
            timestamp: new Date().toISOString()
        });
        localStorage.setItem('inbill-held', JSON.stringify(heldBills));
        this.resetBill();
        this.toast('Bill held', 'success');
    },

    downloadInvoice() {
        this.previewInvoice();
        const downloadWindow = window.open('', '_blank', 'width=900,height=700');
        if (!downloadWindow) {
            this.toast('Popup blocked', 'warning');
            return;
        }
        const html = this.lastInvoiceHtml || this.buildInvoiceMarkup(this.lastInvoice || this.createInvoiceDraft());
        downloadWindow.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Invoice</title></head><body>${html}</body></html>`);
        downloadWindow.document.close();
        setTimeout(() => downloadWindow.print(), 600);
    },

    completeSale() {
        if (this.cart.length === 0) {
            this.toast('No items to sell', 'info');
            return;
        }

        this.showLoader(true);
        window.setTimeout(() => {
            this.showLoader(false);
            const invoice = this.createInvoiceDraft();
            invoice.status = (parseFloat(UI.amountReceived?.value || 0) || 0) >= invoice.grandTotal ? 'Paid' : 'Pending';
            this.lastInvoice = invoice;
            this.lastInvoiceHtml = this.buildInvoiceMarkup(invoice);
            this.saveInvoice(invoice);
            this.loadRecentBills();
            this.resetBill();
            this.openModal(UI.paymentSuccessModal);
            this.toast(invoice.status === 'Paid' ? 'Sale completed' : 'Payment pending', 'success');
        }, 500);
    },

    saveInvoice(invoice) {
        const invoices = JSON.parse(localStorage.getItem('inbill-invoices') || '[]');
        invoices.unshift(invoice);
        localStorage.setItem('inbill-invoices', JSON.stringify(invoices.slice(0, 20)));
    },

    loadRecentBills(showToast = false) {
        const table = document.getElementById('recentBillsTable');
        if (!table) return;
        const invoices = JSON.parse(localStorage.getItem('inbill-invoices') || '[]');
        if (!invoices.length) {
            table.innerHTML = '<tr><td colspan="7"><div class="ib-empty-state"><span class="material-icons">receipt_long</span><h3>No Bills Available</h3><p>Generated invoices will appear here.</p></div></td></tr>';
            if (showToast) this.toast('No invoices saved yet', 'info');
            return;
        }

        table.innerHTML = invoices.map(invoice => `
            <tr>
                <td>${this.escapeHtml(invoice.id)}</td>
                <td>${this.escapeHtml(invoice.paymentMethod || 'Cash')}</td>
                <td>${(invoice.cart || []).length}</td>
                <td>₹${(invoice.grandTotal || 0).toFixed(2)}</td>
                <td>${this.escapeHtml(invoice.paymentMethod || 'Cash')}</td>
                <td><span class="ib-status ${String(invoice.status || 'Paid').toLowerCase()}">${this.escapeHtml(invoice.status || 'Paid')}</span></td>
                <td><button type="button" class="ib-secondary-btn ib-view-bill" data-id="${this.escapeHtml(invoice.id)}">View</button></td>
            </tr>
        `).join('');
        if (showToast) this.toast('Recent bills refreshed', 'success');
    },

    openStoredInvoice(invoiceId) {
        const invoices = JSON.parse(localStorage.getItem('inbill-invoices') || '[]');
        const invoice = invoices.find(item => String(item.id) === String(invoiceId));
        if (!invoice) {
            this.toast('Invoice not found', 'warning');
            return;
        }
        this.lastInvoice = invoice;
        this.lastInvoiceHtml = this.buildInvoiceMarkup(invoice);
        UI.invoicePreviewContent.innerHTML = this.lastInvoiceHtml;
        this.openModal(UI.invoicePreviewModal);
    },

    toggleTheme() {
        document.body.classList.toggle('dark-mode');
        this.setThemeState();
    },

    setThemeState() {
        const dark = document.body.classList.contains('dark-mode');
        if (UI.themeButton) {
            UI.themeButton.textContent = dark ? 'light_mode' : 'dark_mode';
            UI.themeButton.setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
        }
    },

    openModal(modal) {
        if (modal) modal.classList.add('active');
    },

    closeModal(modal) {
        if (modal) modal.classList.remove('active');
    },

    showLoader(show) {
        if (UI.loadingOverlay) UI.loadingOverlay.classList.toggle('active', show);
    },

    toast(message, type = 'info') {
        if (!UI.toastContainer) return;
        const toast = document.createElement('div');
        toast.className = `ib-toast ${type}`;
        toast.textContent = message;
        UI.toastContainer.appendChild(toast);
        window.setTimeout(() => toast.remove(), 3000);
    },

    escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[char]));
    }
};

document.addEventListener('DOMContentLoaded', () => Billing.init());
