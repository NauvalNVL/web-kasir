@extends('layouts.cashier-layout')

@section('styles')
<style>
    .category-btn {
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: 500;
        font-size: 0.9rem;
        white-space: nowrap;
        background-color: var(--bg-secondary);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        transition: all 0.2s ease;
    }
    .category-btn.active, .category-btn:hover {
        background-color: var(--accent-blue);
        color: white;
        border-color: var(--accent-blue);
    }
    
    .product-card {
        border-radius: 16px;
        overflow: hidden;
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        border-color: #475569;
    }
    .product-image-container {
        height: 140px;
        position: relative;
        background: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-price-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background-color: rgba(15, 23, 42, 0.85);
        color: var(--text-primary);
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    .product-stock {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: rgba(16, 185, 129, 0.9);
        color: white;
        font-weight: 600;
        font-size: 0.75rem;
        padding: 2px 8px;
        border-radius: 6px;
    }
    .product-stock.out {
        background-color: rgba(244, 63, 94, 0.9);
    }
    
    .cart-sidebar {
        height: calc(100vh - 80px);
        background-color: var(--bg-secondary);
        border-left: 1px solid var(--border-color);
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .cart-items-container {
        flex-grow: 1;
        overflow-y: auto;
    }
    .cart-item {
        border-bottom: 1px solid var(--border-color);
        padding: 12px;
        transition: all 0.2s ease;
    }
    .cart-item:hover {
        background-color: rgba(255, 255, 255, 0.02);
    }
    .quantity-control {
        display: flex;
        align-items: center;
        background-color: #0f172a;
        border-radius: 8px;
        padding: 2px;
        border: 1px solid var(--border-color);
    }
    .quantity-btn {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        color: var(--text-primary);
        border-radius: 6px;
        font-size: 0.9rem;
    }
    .quantity-btn:hover {
        background-color: #334155;
    }
    
    .checkout-summary {
        background-color: #0f172a;
        border-top: 1px solid var(--border-color);
        padding: 20px;
        border-radius: 0 0 20px 20px;
    }
</style>
@endsection

@section('content')
<!-- Header Navbar -->
<nav class="navbar navbar-expand-lg border-bottom border-secondary py-3 px-4 glass-card mb-4 rounded-0">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="bi bi-cpu text-primary me-3 fs-3"></i>
            <div>
                <h4 class="mb-0 fw-bold text-white">NVCoffee POS</h4>
                <small class="text-secondary"><i class="bi bi-terminal me-1"></i> Aktif di <strong>{{ $terminal->name }}</strong></small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('customer.display', $terminal->slug) }}" target="_blank" class="btn btn-outline-custom">
                <i class="bi bi-display me-2"></i> Buka Layar Pelanggan
            </a>
            <a href="{{ route('cashier.select_terminal') }}" class="btn btn-outline-custom text-danger border-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Tutup Kasir
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 pb-4">
    <div class="row g-4">
        <!-- Catalog Column (Left) -->
        <div class="col-lg-8">
            <!-- Search & Filters -->
            <div class="glass-card p-4 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" id="product-search" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Cari menu kopi atau makanan...">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="d-flex gap-2 overflow-x-auto pb-1 custom-scrollbar" id="category-filters">
                            <button class="category-btn active" data-category-id="">Semua</button>
                            @foreach($categories as $category)
                                <button class="category-btn" data-category-id="{{ $category->id }}">{{ $category->name }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 custom-scrollbar" id="product-grid" style="max-height: calc(100vh - 270px); overflow-y: auto;">
                <!-- Dynamically populated via JS -->
            </div>
        </div>

        <!-- Cart Column (Right) -->
        <div class="col-lg-4">
            <div class="cart-sidebar glass-card shadow-lg">
                <!-- Header -->
                <div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center bg-dark">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-cart3 text-primary me-2"></i> Keranjang Belanja</h5>
                    <button class="btn btn-sm btn-outline-custom text-danger border-danger py-1 px-3 fs-7" id="clear-cart-btn">
                        <i class="bi bi-trash"></i> Bersihkan
                    </button>
                </div>

                <!-- Cart Items -->
                <div class="cart-items-container custom-scrollbar" id="cart-items-list">
                    <!-- Dynamically populated via JS -->
                </div>

                <!-- Topping/Options Modal -->
                <div class="modal fade" id="toppingModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="toppingModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-dark border-secondary text-white rounded-4">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title fw-bold text-white" id="toppingModalLabel"><i class="bi bi-plus-circle text-primary me-2"></i> Tambah Topping</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <input type="hidden" id="topping-cart-item-id">
                                <div id="topping-list">
                                    <!-- Dynamically populated via JS -->
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-outline-custom px-4 py-2" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-success-custom px-5 py-2" id="save-topping-btn">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Note Modal -->
                <div class="modal fade" id="noteModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-dark border-secondary text-white rounded-4">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title fw-bold text-white" id="noteModalLabel"><i class="bi bi-pencil text-primary me-2"></i> Tambah Catatan</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <input type="hidden" id="note-cart-item-id">
                                <div class="mb-3">
                                    <label for="item-note" class="form-label text-secondary fw-semibold">Catatan Pesanan</label>
                                    <textarea class="form-control bg-dark border-secondary text-white shadow-none" id="item-note" rows="3" placeholder="Contoh: Kurangi gula, tambah es..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-outline-custom px-4 py-2" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-success-custom px-5 py-2" id="save-note-btn">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Checkout Summary -->
                <div class="checkout-summary">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <span class="fw-bold" id="checkout-subtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary">Diskon</span>
                        <span class="fw-bold text-danger" id="checkout-discount">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary">
                        <span class="text-secondary">Pajak (10%)</span>
                        <span class="fw-bold" id="checkout-tax">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5 fw-bold text-white">Grand Total</span>
                        <span class="fs-4 fw-extrabold text-primary" id="checkout-total">Rp 0</span>
                    </div>

                    <!-- Payment Button Trigger -->
                    <button class="btn btn-success-custom w-100 py-3 fs-5" id="checkout-btn" disabled>
                        <i class="bi bi-credit-card-2-front me-2"></i> Pilih Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary text-white rounded-4">
            <div class="modal-header border-secondary">
                <h5 class="modal-title fw-bold text-white" id="paymentModalLabel"><i class="bi bi-wallet2 text-primary me-2"></i> Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <span class="text-secondary small d-block">TOTAL TAGIHAN</span>
                    <h2 class="text-primary fw-bold" id="modal-grand-total">Rp 0</h2>
                    <input type="hidden" id="modal-order-id">
                </div>

                <!-- 1. Select Payment Method -->
                <div class="mb-4" id="payment-method-selector">
                    <label class="form-label text-secondary fw-semibold mb-2">Metode Pembayaran</label>
                    <div class="row g-2">
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-cash" value="cash" checked autocomplete="off">
                            <label class="btn btn-outline-custom w-100 py-3 rounded-3 d-flex flex-column align-items-center justify-content-center" for="pay-cash">
                                <i class="bi bi-cash fs-3 mb-1"></i>
                                <span class="small fw-semibold">Tunai</span>
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris" autocomplete="off">
                            <label class="btn btn-outline-custom w-100 py-3 rounded-3 d-flex flex-column align-items-center justify-content-center" for="pay-qris">
                                <i class="bi bi-qr-code fs-3 mb-1"></i>
                                <span class="small fw-semibold">QRIS</span>
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-debit" value="debit" autocomplete="off">
                            <label class="btn btn-outline-custom w-100 py-3 rounded-3 d-flex flex-column align-items-center justify-content-center" for="pay-debit">
                                <i class="bi bi-credit-card fs-3 mb-1"></i>
                                <span class="small fw-semibold">Debit</span>
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="payment_method" id="pay-transfer" value="transfer" autocomplete="off">
                            <label class="btn btn-outline-custom w-100 py-3 rounded-3 d-flex flex-column align-items-center justify-content-center" for="pay-transfer">
                                <i class="bi bi-bank fs-3 mb-1"></i>
                                <span class="small fw-semibold">Transfer</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 2. Tunai Cash Inputs -->
                <div class="mb-4" id="cash-input-group">
                    <label for="amount_paid" class="form-label text-secondary fw-semibold">Nominal Diterima</label>
                    <div class="input-group input-group-lg mb-3">
                        <span class="input-group-text bg-secondary border-secondary text-white">Rp</span>
                        <input type="number" id="amount_paid" class="form-control bg-dark border-secondary text-white shadow-none" placeholder="Masukkan jumlah uang...">
                    </div>
                    
                    <!-- Quick cash choices -->
                    <div class="d-flex flex-wrap gap-2 mb-3" id="quick-cash-buttons">
                        <!-- Buttons will be generated by JS dynamically based on total -->
                    </div>

                    <div class="p-3 bg-secondary rounded-3 d-flex justify-content-between align-items-center">
                        <span class="text-secondary fw-medium">Kembalian</span>
                        <h4 class="mb-0 text-success fw-bold" id="cash-change">Rp 0</h4>
                    </div>
                </div>

                <!-- 3. QRIS, Debit, and Transfer Wait Screen -->
                <div class="mb-4 d-none" id="non-cash-info">
                    <div class="alert alert-primary text-center border-primary rounded-3 py-3" role="alert" id="non-cash-alert">
                        <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                        <h6 class="alert-heading fw-bold mb-1 pulse-text" id="non-cash-title">Menunggu Pembayaran Pelanggan...</h6>
                        <p class="small mb-0 text-secondary" id="non-cash-desc">Silakan minta pelanggan memindai QR Code / memproses pembayaran pada layar display.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-custom px-4 py-2" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success-custom px-5 py-2" id="submit-payment-btn">Proses Transaksi</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Load Cashier Client Logic JS -->
@vite(['resources/js/cashier.js'])
@endsection
