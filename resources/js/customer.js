document.addEventListener('DOMContentLoaded', function() {
    const terminalId = document.getElementById('terminal-id').value;

    // DOM Screen Elements
    const welcomeScreen = document.getElementById('welcome-screen');
    const cartScreen = document.getElementById('cart-screen');
    const paymentScreen = document.getElementById('payment-screen');
    const successScreen = document.getElementById('success-screen');

    // DOM Dynamic Elements
    const cartItemsList = document.getElementById('cart-items-list');
    const cartSubtotal = document.getElementById('cart-subtotal');
    const cartDiscount = document.getElementById('cart-discount');
    const cartTax = document.getElementById('cart-tax');
    const cartTotal = document.getElementById('cart-total');

    // DOM Payment Elements
    const paymentGrandTotal = document.getElementById('payment-grand-total');
    const paymentInvoice = document.getElementById('payment-invoice');
    const qrisPaymentView = document.getElementById('qris-payment-view');
    const cashPaymentView = document.getElementById('cash-payment-view');
    const debitPaymentView = document.getElementById('debit-payment-view');
    const transferPaymentView = document.getElementById('transfer-payment-view');
    const qrisImage = document.getElementById('qris-image');
    const cashDisplayTotal = document.getElementById('cash-display-total');
    const cashDisplayPaid = document.getElementById('cash-display-paid');
    const cashDisplayChange = document.getElementById('cash-display-change');

    // Success Screen DOM Elements
    const receiptInvoice = document.getElementById('receipt-invoice');
    const receiptItemsList = document.getElementById('receipt-items');
    const receiptTotal = document.getElementById('receipt-total');
    const receiptTax = document.getElementById('receipt-tax');
    const receiptPaid = document.getElementById('receipt-paid');
    const receiptChange = document.getElementById('receipt-change');
    const receiptChangeRow = document.getElementById('receipt-change-row');
    const receiptMethodLabel = document.getElementById('receipt-method-label');

    let successTimeout = null;

    // Switch screen view helper
    function showScreen(targetScreen) {
        // Clear any pending success redirect timeout
        if (successTimeout) {
            clearTimeout(successTimeout);
            successTimeout = null;
        }

        [welcomeScreen, cartScreen, paymentScreen, successScreen].forEach(screen => {
            if (screen) screen.classList.add('d-none');
        });
        if (targetScreen) targetScreen.classList.remove('d-none');
    }

    // --- Laravel Echo Realtime Connection ---
    if (window.Echo) {
        window.Echo.channel(`terminal.${terminalId}`)
            .listen('.App\\Features\\Realtime\\Events\\CartUpdated', (event) => {
                const cart = event.cart;
                
                if (!cart || cart.items.length === 0) {
                    showScreen(welcomeScreen);
                    return;
                }

                // Show cart screen & update items
                showScreen(cartScreen);
                updateCartDOM(cart);
            })
            .listen('.App\\Features\\Realtime\\Events\\CartCleared', () => {
                showScreen(welcomeScreen);
            })
            .listen('.App\\Features\\Realtime\\Events\\PaymentInitiated', (event) => {
                showScreen(paymentScreen);
                
                paymentGrandTotal.innerText = 'Rp ' + formatRupiah(event.grandTotal);
                paymentInvoice.innerText = event.invoiceNumber;

                qrisPaymentView.classList.add('d-none');
                cashPaymentView.classList.add('d-none');
                debitPaymentView.classList.add('d-none');
                transferPaymentView.classList.add('d-none');

                if (event.paymentMethod === 'qris') {
                    qrisPaymentView.classList.remove('d-none');
                    qrisImage.src = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(event.qrisPayload)}`;
                } else if (event.paymentMethod === 'cash') {
                    cashPaymentView.classList.remove('d-none');
                    cashDisplayTotal.innerText = 'Rp ' + formatRupiah(event.grandTotal);
                    cashDisplayPaid.innerText = 'Rp 0';
                    cashDisplayChange.innerText = 'Rp 0';
                } else if (event.paymentMethod === 'debit') {
                    debitPaymentView.classList.remove('d-none');
                } else if (event.paymentMethod === 'transfer') {
                    transferPaymentView.classList.remove('d-none');
                }
            })
            .listen('.App\\Features\\Realtime\\Events\\PaymentUpdated', (event) => {
                if (event.paymentMethod === 'cash') {
                    cashDisplayPaid.innerText = 'Rp ' + formatRupiah(event.amountPaid);
                    const change = event.changeAmount;
                    cashDisplayChange.innerText = 'Rp ' + formatRupiah(change);
                }
            })
            .listen('.App\\Features\\Realtime\\Events\\PaymentCompleted', (event) => {
                showScreen(successScreen);
                
                const order = event.order;
                const payment = event.payment;

                const method = payment.payment_method;

                receiptInvoice.innerText = order.invoice_number;
                receiptTotal.innerText = 'Rp ' + formatRupiah(order.grand_total);
                receiptTax.innerText = 'Rp ' + formatRupiah(order.tax);

                if (method === 'cash') {
                    receiptMethodLabel.innerText = 'Uang Tunai';
                    receiptPaid.innerText = 'Rp ' + formatRupiah(payment.amount_paid);
                    receiptChange.innerText = 'Rp ' + formatRupiah(payment.change_amount);
                    receiptChangeRow.classList.remove('d-none');
                } else {
                    const methodLabel = method === 'qris' ? 'QRIS' : method === 'debit' ? 'Debit' : method === 'transfer' ? 'Transfer' : method.toUpperCase();
                    receiptMethodLabel.innerText = methodLabel;
                    receiptPaid.innerText = 'Rp ' + formatRupiah(payment.amount_paid);
                    receiptChange.innerText = 'Rp 0';
                    receiptChangeRow.classList.add('d-none');
                }

                receiptItemsList.innerHTML = '';
                order.items.forEach(item => {
                    const row = document.createElement('div');
                    row.className = 'd-flex justify-content-between mb-1 small text-dark';
                    row.innerHTML = `
                        <span>${item.product.name} (x${item.quantity})</span>
                        <span>Rp ${formatRupiah(item.subtotal)}</span>
                    `;
                    receiptItemsList.appendChild(row);
                });

                successTimeout = setTimeout(() => {
                    showScreen(welcomeScreen);
                }, 8000);
            });
    }

    // Helper to update items listing in cart view
    function updateCartDOM(cart) {
        cartItemsList.innerHTML = '';

        cart.items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-start mb-3 py-2 border-bottom border-secondary-subtle';
            
            let optionsHtml = '';
            if (item.options && item.options.length > 0) {
                optionsHtml = '<div class="mt-1">';
                item.options.forEach(opt => {
                    optionsHtml += `<small class="text-info d-block">+ ${opt.name} (x${opt.pivot.quantity}) - Rp ${formatRupiah(opt.pivot.price)}</small>`;
                });
                optionsHtml += '</div>';
            }

            let noteHtml = '';
            if (item.note) {
                noteHtml = `<div class="mt-1"><small class="text-warning"><i class="bi bi-chat-text"></i> ${item.note}</small></div>`;
            }

            row.innerHTML = `
                <div style="flex: 1;">
                    <h5 class="mb-1 fw-bold text-white">${item.menu.name}</h5>
                    <small class="text-secondary">${item.quantity} x Rp ${formatRupiah(item.price)}</small>
                    ${noteHtml}
                    ${optionsHtml}
                </div>
                <div class="text-end ms-3">
                    <span class="fw-bold text-white">Rp ${formatRupiah(item.subtotal)}</span>
                </div>
            `;
            cartItemsList.appendChild(row);
        });

        cartSubtotal.innerText = 'Rp ' + formatRupiah(cart.subtotal);
        cartDiscount.innerText = '- Rp ' + formatRupiah(cart.discount);
        cartTax.innerText = 'Rp ' + formatRupiah(cart.tax);
        cartTotal.innerText = 'Rp ' + formatRupiah(cart.grand_total);
    }

    // Number formatter utility
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }
});
