document.addEventListener('DOMContentLoaded', function () {
    // API headers helper
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest'
    };

    const fetchOptions = {
        method: 'POST',
        headers,
        credentials: 'same-origin',
        body: undefined
    };

    // State Variables
    let currentCategoryId = '';
    let currentSearch = '';
    let activeCart = null;
    let activeOrder = null;

    // DOM Elements
    const productGrid = document.getElementById('product-grid');
    const categoryFilters = document.getElementById('category-filters');
    const productSearch = document.getElementById('product-search');
    
    const cartItemsList = document.getElementById('cart-items-list');
    const checkoutSubtotal = document.getElementById('checkout-subtotal');
    const checkoutDiscount = document.getElementById('checkout-discount');
    const checkoutTax = document.getElementById('checkout-tax');
    const checkoutTotal = document.getElementById('checkout-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    const clearCartBtn = document.getElementById('clear-cart-btn');

    // Payment Modal Elements
    const paymentModalEl = document.getElementById('paymentModal');
    let paymentModalObj = null;
    if (paymentModalEl) {
        paymentModalObj = new bootstrap.Modal(paymentModalEl);
    }
    const modalGrandTotal = document.getElementById('modal-grand-total');
    const modalOrderId = document.getElementById('modal-order-id');
    const amountPaidInput = document.getElementById('amount_paid');
    const cashChangeEl = document.getElementById('cash-change');
    const quickCashButtonsContainer = document.getElementById('quick-cash-buttons');
    const submitPaymentBtn = document.getElementById('submit-payment-btn');
    const cashInputGroup = document.getElementById('cash-input-group');
    const nonCashInfo = document.getElementById('non-cash-info');
    
    // --- 1. Load Products Catalog ---
    async function fetchProducts() {
        productGrid.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="text-secondary mt-2">Memuat katalog produk...</p>
            </div>
        `;

        try {
            const url = new URL('/cashier/products', window.location.origin);
            if (currentCategoryId) url.searchParams.append('category_id', currentCategoryId);
            if (currentSearch) url.searchParams.append('search', currentSearch);

            const response = await fetch(url.toString(), { headers });
            const products = await response.json();
            
            renderProducts(products);
        } catch (error) {
            console.error('Error fetching products:', error);
            productGrid.innerHTML = `
                <div class="col-12 text-center py-5 text-danger">
                    <i class="bi bi-exclamation-circle fs-1"></i>
                    <p class="mt-2">Gagal memuat produk. Hubungi admin.</p>
                </div>
            `;
        }
    }

    function renderProducts(products) {
        productGrid.innerHTML = '';
        
        if (products.length === 0) {
            productGrid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox text-secondary" style="font-size: 3rem;"></i>
                    <p class="text-secondary mt-2">Tidak ada produk ditemukan.</p>
                </div>
            `;
            return;
        }

        products.forEach(product => {
            const isOutOfStock = product.stock <= 0;
            const card = document.createElement('div');
            card.className = 'col';
            card.innerHTML = `
                <div class="product-card h-100 d-flex flex-column justify-content-between p-3 ${isOutOfStock ? 'opacity-50 pointer-events-none' : ''}" data-product-id="${product.id}">
                    <div class="product-image-container rounded-3 mb-3">
                        ${product.image_path 
                            ? `<img src="${product.image_path}" class="product-img" alt="${product.name}">` 
                            : `<i class="bi bi-cup-hot text-secondary" style="font-size: 2.5rem;"></i>`
                        }
                        <span class="product-price-badge">Rp ${formatRupiah(product.price)}</span>
                        <span class="product-stock ${isOutOfStock ? 'out' : ''}">Stok: ${product.stock}</span>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-white text-truncate">${product.name}</h6>
                        <p class="text-secondary small mb-0 text-truncate">${product.category?.name || 'Uncategorized'}</p>
                    </div>
                </div>
            `;
            
            if (!isOutOfStock) {
                card.querySelector('.product-card').addEventListener('click', () => {
                    addToCart(product.id);
                });
            }
            productGrid.appendChild(card);
        });
    }

    // --- 2. Cart Operations ---
    async function addToCart(menuId) {
        try {
            const response = await fetch('/cashier/cart/add', {
                method: 'POST',
                headers,
                body: JSON.stringify({ menu_id: menuId, quantity: 1 })
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error adding to cart:', error);
        }
    }

    async function updateCartItem(itemId, quantity, discount = 0) {
        try {
            const response = await fetch(`/cashier/cart/update/${itemId}`, {
                method: 'POST',
                headers,
                body: JSON.stringify({ quantity, discount })
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error updating cart item:', error);
        }
    }

    async function updateCartItemNote(itemId, note) {
        try {
            const response = await fetch(`/cashier/cart/update-note/${itemId}`, {
                method: 'POST',
                headers,
                body: JSON.stringify({ note })
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error updating cart item note:', error);
        }
    }

    async function updateCartItemOptions(itemId, options) {
        try {
            const response = await fetch(`/cashier/cart/update-options/${itemId}`, {
                method: 'POST',
                headers,
                body: JSON.stringify({ options })
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error updating cart item options:', error);
        }
    }

    async function removeCartItem(itemId) {
        try {
            const response = await fetch(`/cashier/cart/remove/${itemId}`, {
                method: 'DELETE',
                headers
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error removing cart item:', error);
        }
    }

    async function clearCart() {
        if (!confirm('Apakah Anda yakin ingin mengosongkan keranjang belanja?')) return;
        try {
            const response = await fetch('/cashier/cart/clear', {
                method: 'POST',
                headers
            });
            const data = await response.json();
            updateCartUI(data.cart);
        } catch (error) {
            console.error('Error clearing cart:', error);
        }
    }

    // Load initial cart status
    function initializeCartFromDOM() {
        // Cart is already rendered server-side by Blade.
        // We only need to sync the activeCart state when the JS takes over.
    }

    async function refreshCartFromServer() {
        // Intentionally left blank.
        // Cart updates are handled by event responses after add/update/remove actions.
    }

    function updateCartUI(cart) {
        activeCart = cart;
        cartItemsList.innerHTML = '';

        if (!cart || cart.items.length === 0) {
            cartItemsList.innerHTML = `
                <div class="text-center py-5 text-secondary">
                    <i class="bi bi-cart-x" style="font-size: 2.5rem;"></i>
                    <p class="mt-2 small">Keranjang belanja kosong</p>
                </div>
            `;
            checkoutSubtotal.innerText = 'Rp 0';
            checkoutDiscount.innerText = '- Rp 0';
            checkoutTax.innerText = 'Rp 0';
            checkoutTotal.innerText = 'Rp 0';
            checkoutBtn.disabled = true;
            return;
        }

        cart.items.forEach(item => {
            const cartRow = document.createElement('div');
            cartRow.className = 'cart-item d-flex justify-content-between align-items-start';
            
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
                noteHtml = `<small class="text-warning mt-1 d-block"><i class="bi bi-chat-text"></i> ${item.note}</small>`;
            }

            cartRow.innerHTML = `
                <div style="flex-grow: 1; max-width: 55%;" class="me-2">
                    <h6 class="mb-0 text-white fw-semibold text-truncate">${item.menu.name}</h6>
                    <small class="text-secondary">Rp ${formatRupiah(item.price)}</small>
                    ${item.discount > 0 ? `<div class="text-danger fs-8">Potongan: Rp ${formatRupiah(item.discount)}/item</div>` : ''}
                    ${optionsHtml}
                    ${noteHtml}
                </div>
                <div class="d-flex flex-column align-items-end gap-1">
                    <div class="quantity-control">
                        <button class="quantity-btn dec-btn"><i class="bi-dash-lg"></i></button>
                        <span class="px-2 text-white fw-bold small">${item.quantity}</span>
                        <button class="quantity-btn inc-btn"><i class="bi-plus-lg"></i></button>
                    </div>
                    <div class="d-flex gap-1 mt-1">
                        <button class="btn btn-sm btn-outline-secondary py-1 px-2 note-btn" title="Tambah Catatan"><i class="bi bi-pencil fs-6"></i></button>
                        <button class="btn btn-sm btn-outline-secondary py-1 px-2 topping-btn" title="Tambah Topping"><i class="bi bi-plus-circle fs-6"></i></button>
                        <button class="btn btn-link text-danger p-0 delete-item-btn"><i class="bi bi-x-circle fs-5"></i></button>
                    </div>
                </div>
            `;

            // Bind actions
            cartRow.querySelector('.dec-btn').addEventListener('click', () => {
                if (item.quantity > 1) {
                    updateCartItem(item.id, item.quantity - 1, item.discount);
                } else {
                    removeCartItem(item.id);
                }
            });

            cartRow.querySelector('.inc-btn').addEventListener('click', () => {
                updateCartItem(item.id, item.quantity + 1, item.discount);
            });

            cartRow.querySelector('.delete-item-btn').addEventListener('click', () => {
                removeCartItem(item.id);
            });

            cartRow.querySelector('.note-btn').addEventListener('click', () => {
                openNoteModal(item);
            });

            cartRow.querySelector('.topping-btn').addEventListener('click', () => {
                openToppingModal(item);
            });

            cartItemsList.appendChild(cartRow);
        });

        checkoutSubtotal.innerText = 'Rp ' + formatRupiah(cart.subtotal);
        checkoutDiscount.innerText = '- Rp ' + formatRupiah(cart.discount);
        checkoutTax.innerText = 'Rp ' + formatRupiah(cart.tax);
        checkoutTotal.innerText = 'Rp ' + formatRupiah(cart.grand_total);
        checkoutBtn.disabled = false;
    }

    // --- 3. Checkout Pipeline ---
    checkoutBtn.addEventListener('click', async function () {
        if (!activeCart || activeCart.items.length === 0) return;
        
        // Disable button to prevent double submits
        checkoutBtn.disabled = true;

        try {
            // First step: initiate payment. We default to 'cash' on screen initiation
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            const response = await fetch('/cashier/checkout/initiate-payment', {
                method: 'POST',
                headers,
                credentials: 'same-origin',
                body: JSON.stringify({ payment_method: selectedMethod })
            });

            const data = await response.json();
            
            if (data.order) {
                activeOrder = data.order;
                
                // Show modal and update inputs
                modalGrandTotal.innerText = 'Rp ' + formatRupiah(activeOrder.grand_total);
                modalOrderId.value = activeOrder.id;
                
                // Reset cash input fields
                amountPaidInput.value = '';
                cashChangeEl.innerText = 'Rp 0';
                cashChangeEl.className = 'mb-0 text-success fw-bold';
                
                // Populate quick cash options
                generateQuickCashButtons(activeOrder.grand_total);
                
                // Trigger change event to initialize view components
                handlePaymentMethodChange(selectedMethod);
                
                paymentModalObj.show();
            }
        } catch (error) {
            console.error('Error initiating checkout:', error);
            alert('Gagal memulai checkout.');
        } finally {
            checkoutBtn.disabled = false;
        }
    });

    // Handle radios click (tunai/qris/debit/transfer)
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', async function() {
            const method = this.value;
            handlePaymentMethodChange(method);
            
            // Immediately broadcast state change to customer display
            if (activeOrder) {
                try {
                    await fetch('/cashier/checkout/initiate-payment', {
                        method: 'POST',
                        headers,
                        credentials: 'same-origin',
                        body: JSON.stringify({ payment_method: method })
                    });
                } catch (e) {
                    console.error('Error updating payment method broadcast:', e);
                }
            }
        });
    });

    function handlePaymentMethodChange(method) {
        if (method === 'cash') {
            cashInputGroup.classList.remove('d-none');
            nonCashInfo.classList.add('d-none');
            submitPaymentBtn.innerText = 'Proses Transaksi';
            amountPaidInput.focus();
        } else {
            cashInputGroup.classList.add('d-none');
            nonCashInfo.classList.remove('d-none');
            submitPaymentBtn.innerText = 'Konfirmasi Bayar';
            
            const titleEl = document.getElementById('non-cash-title');
            const descEl = document.getElementById('non-cash-desc');
            if (method === 'qris') {
                titleEl.innerText = 'Menunggu Pembayaran QRIS...';
                descEl.innerText = 'Silakan minta pelanggan memindai QR Code pada layar display.';
            } else if (method === 'debit') {
                titleEl.innerText = 'Menunggu Pembayaran Debit...';
                descEl.innerText = 'Silakan minta pelanggan mengesek atau menap kartu Debit pada mesin EDC.';
            } else if (method === 'transfer') {
                titleEl.innerText = 'Menunggu Pembayaran Transfer...';
                descEl.innerText = 'Silakan minta pelanggan melakukan transfer ke rekening toko dan konfirmasi pembayaran.';
            }
            
            if (activeOrder) {
                amountPaidInput.value = activeOrder.grand_total;
            }
        }
    }

    // Calculate cash change and broadcast to customer display
    let amountDebounceTimer;
    amountPaidInput.addEventListener('input', function() {
        if (!activeOrder) return;
        const total = parseFloat(activeOrder.grand_total);
        const paid = parseFloat(this.value) || 0;
        
        const change = paid - total;
        if (change >= 0) {
            cashChangeEl.innerText = 'Rp ' + formatRupiah(change);
            cashChangeEl.className = 'mb-0 text-success fw-bold';
        } else {
            cashChangeEl.innerText = 'Kurang Rp ' + formatRupiah(Math.abs(change));
            cashChangeEl.className = 'mb-0 text-danger fw-bold';
        }

        clearTimeout(amountDebounceTimer);
        amountDebounceTimer = setTimeout(async () => {
            const method = document.querySelector('input[name="payment_method"]:checked').value;
            if (method === 'cash' && activeOrder) {
                try {
                    await fetch('/cashier/checkout/update-payment-amount', {
                        method: 'POST',
                        headers,
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            order_id: activeOrder.id,
                            amount_paid: paid
                        })
                    });
                } catch (e) {
                    console.error('Error updating payment amount broadcast:', e);
                }
            }
        }, 300);
    });

    function generateQuickCashButtons(totalAmount) {
        quickCashButtonsContainer.innerHTML = '';
        const total = parseFloat(totalAmount);
        
        // Options: Pas, and next rounded up configurations
        const options = [total];
        
        const denominations = [10000, 20000, 50000, 100000];
        denominations.forEach(denom => {
            if (denom > total) {
                options.push(denom);
            }
        });
        
        // Add double of total if it falls into specific configurations
        const nextRounded = Math.ceil(total / 50000) * 50000;
        if (!options.includes(nextRounded)) options.push(nextRounded);
        
        // Filter unique options and sort ascending
        const uniqueOptions = [...new Set(options)].sort((a, b) => a - b);
        
        uniqueOptions.forEach(opt => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-light btn-sm rounded-3 py-2 px-3 border-secondary text-white';
            btn.innerText = opt === total ? 'Uang Pas' : 'Rp ' + formatRupiah(opt);
            btn.addEventListener('click', () => {
                amountPaidInput.value = opt;
                amountPaidInput.dispatchEvent(new Event('input'));
            });
            quickCashButtonsContainer.appendChild(btn);
        });
    }

    // Confirm and complete transaction
    submitPaymentBtn.addEventListener('click', async function() {
        if (!activeOrder || !activeOrder.id) {
            alert('Tidak ada pesanan aktif. Silakan mulai pembayaran dari keranjang.');
            console.error('Complete payment blocked: activeOrder missing', activeOrder);
            return;
        }

        const orderId = activeOrder.id;
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const amountPaid = method === 'cash'
            ? (parseFloat(amountPaidInput.value) || 0)
            : parseFloat(activeOrder.grand_total);

        if (method === 'cash' && amountPaid < parseFloat(activeOrder.grand_total)) {
            alert('Jumlah uang yang dibayarkan kurang!');
            return;
        }

        submitPaymentBtn.disabled = true;

        try {
            console.log('Completing payment:', { orderId, method, amountPaid });
            const response = await fetch('/cashier/checkout/complete-payment', {
                method: 'POST',
                headers,
                credentials: 'same-origin',
                body: JSON.stringify({
                    order_id: orderId,
                    payment_method: method,
                    amount_paid: amountPaid
                })
            });

            let data;
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                data = await response.json();
            } else {
                const text = await response.text();
                console.error('Non-JSON response from complete-payment:', response.status, text);
                alert('Gagal memproses pembayaran. Server mengembalikan data tidak valid.');
                return;
            }

            console.log('Complete payment response:', response.status, data);

            if (data.error) {
                alert(data.error);
                return;
            }

            paymentModalObj.hide();

            alert('Transaksi selesai! Invoice: ' + (data.order?.invoice_number || activeOrder.invoice_number || '-'));

            activeOrder = null;
            updateCartUI(null);
            fetchProducts();

            document.getElementById('pay-cash').checked = true;
        } catch (error) {
            console.error('Error completing payment:', error);
            alert('Gagal menyelesaikan pembayaran.');
        } finally {
            submitPaymentBtn.disabled = false;
        }
    });

    // --- 4. Search & Filter Listeners ---
    productSearch.addEventListener('input', debounce(function () {
        currentSearch = this.value;
        fetchProducts();
    }, 400));

    categoryFilters.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            categoryFilters.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            currentCategoryId = this.dataset.categoryId;
            fetchProducts();
        });
    });

    clearCartBtn.addEventListener('click', clearCart);

    // --- Helper functions ---
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func.apply(this, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // --- Note Modal Functions ---
    const noteModalEl = document.getElementById('noteModal');
    let noteModalObj = null;
    if (noteModalEl) {
        noteModalObj = new bootstrap.Modal(noteModalEl);
    }
    const noteItemId = document.getElementById('note-cart-item-id');
    const itemNoteInput = document.getElementById('item-note');
    const saveNoteBtn = document.getElementById('save-note-btn');

    function openNoteModal(item) {
        noteItemId.value = item.id;
        itemNoteInput.value = item.note || '';
        noteModalObj.show();
    }

    saveNoteBtn.addEventListener('click', async function() {
        const itemId = noteItemId.value;
        const note = itemNoteInput.value;
        
        await updateCartItemNote(itemId, note);
        noteModalObj.hide();
    });

    // --- Topping Modal Functions ---
    const toppingModalEl = document.getElementById('toppingModal');
    let toppingModalObj = null;
    if (toppingModalEl) {
        toppingModalObj = new bootstrap.Modal(toppingModalEl);
    }
    const toppingItemId = document.getElementById('topping-cart-item-id');
    const toppingList = document.getElementById('topping-list');
    const saveToppingBtn = document.getElementById('save-topping-btn');
    let currentToppingItem = null;

    async function openToppingModal(item) {
        currentToppingItem = item;
        toppingItemId.value = item.id;
        
        // Fetch available menu options
        try {
            const response = await fetch('/admin/menu-option');
            const html = await response.text();
            // Parse the HTML to extract options or create a dedicated API endpoint
            // For now, let's create a simple list of options
            toppingList.innerHTML = `
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-secondary mt-2">Memuat topping...</p>
                </div>
            `;
            
            // Fetch menu options via API (we'll need to create this endpoint)
            const optionsResponse = await fetch('/cashier/menu-options');
            const options = await optionsResponse.json();
            
            renderToppingOptions(options, item.options || []);
            toppingModalObj.show();
        } catch (error) {
            console.error('Error loading toppings:', error);
            toppingList.innerHTML = `
                <div class="text-center py-3 text-danger">
                    <i class="bi bi-exclamation-circle"></i>
                    <p class="mt-2">Gagal memuat topping</p>
                </div>
            `;
        }
    }

    function renderToppingOptions(options, selectedOptions) {
        if (options.length === 0) {
            toppingList.innerHTML = `
                <div class="text-center py-3 text-secondary">
                    <p>Tidak ada topping tersedia</p>
                </div>
            `;
            return;
        }

        toppingList.innerHTML = '';
        options.forEach(option => {
            const isSelected = selectedOptions.some(opt => opt.id === option.id);
            const selectedQty = isSelected ? selectedOptions.find(opt => opt.id === option.id).pivot.quantity : 1;
            
            const optionRow = document.createElement('div');
            optionRow.className = 'd-flex justify-content-between align-items-center mb-2 p-2 bg-secondary rounded';
            optionRow.innerHTML = `
                <div class="form-check">
                    <input class="form-check-input topping-checkbox" type="checkbox" value="${option.id}" ${isSelected ? 'checked' : ''} data-price="${option.price}" data-name="${option.name}">
                    <label class="form-check-label text-white">
                        ${option.name}
                        <small class="text-secondary d-block">Rp ${formatRupiah(option.price)}</small>
                    </label>
                </div>
                <div class="quantity-control" style="display: ${isSelected ? 'flex' : 'none'};">
                    <button class="quantity-btn topping-qty-dec" data-option-id="${option.id}"><i class="bi-dash-lg"></i></button>
                    <span class="px-2 text-white fw-bold small topping-qty">${selectedQty}</span>
                    <button class="quantity-btn topping-qty-inc" data-option-id="${option.id}"><i class="bi-plus-lg"></i></button>
                </div>
            `;
            
            toppingList.appendChild(optionRow);
        });

        // Bind events
        toppingList.querySelectorAll('.topping-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const qtyControl = this.closest('.d-flex').querySelector('.quantity-control');
                qtyControl.style.display = this.checked ? 'flex' : 'none';
            });
        });

        toppingList.querySelectorAll('.topping-qty-dec').forEach(btn => {
            btn.addEventListener('click', function() {
                const qtySpan = this.nextElementSibling;
                let qty = parseInt(qtySpan.textContent);
                if (qty > 1) {
                    qtySpan.textContent = qty - 1;
                }
            });
        });

        toppingList.querySelectorAll('.topping-qty-inc').forEach(btn => {
            btn.addEventListener('click', function() {
                const qtySpan = this.previousElementSibling;
                let qty = parseInt(qtySpan.textContent);
                qtySpan.textContent = qty + 1;
            });
        });
    }

    saveToppingBtn.addEventListener('click', async function() {
        const itemId = toppingItemId.value;
        const selectedOptions = [];
        
        toppingList.querySelectorAll('.topping-checkbox:checked').forEach(checkbox => {
            const qtyControl = checkbox.closest('.d-flex').querySelector('.quantity-control');
            const qty = parseInt(qtyControl.querySelector('.topping-qty').textContent);
            selectedOptions.push({
                id: checkbox.value,
                quantity: qty
            });
        });
        
        await updateCartItemOptions(itemId, selectedOptions);
        toppingModalObj.hide();
    });

    // Initialize application
    fetchProducts();
    refreshCartFromServer();
});
