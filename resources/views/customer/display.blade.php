@extends('layouts.customer-layout')

@section('styles')
<style>
    .brand-section {
        background: linear-gradient(135deg, #1e1b4b 0%, #311042 100%);
        border-radius: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.05);
        position: relative;
        overflow: hidden;
    }
    .brand-section::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
        top: -100px;
        right: -100px;
    }
    .brand-section::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, rgba(0, 0, 0, 0) 70%);
        bottom: -100px;
        left: -100px;
    }
    
    .qris-code {
        width: 250px;
        height: 250px;
        padding: 15px;
        background-color: white;
        border-radius: 16px;
        display: inline-block;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }
    
    .receipt-paper {
        background-color: #ffffff;
        color: #1e293b;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        max-width: 450px;
        margin: 0 auto;
        position: relative;
    }
    .receipt-paper::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: -10px;
        height: 10px;
        background: linear-gradient(-45deg, #ffffff 5px, transparent 0), linear-gradient(45deg, #ffffff 5px, transparent 0);
        background-size: 10px 10px;
    }
    .receipt-paper::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -10px;
        height: 10px;
        background: linear-gradient(-45deg, transparent 5px, #ffffff 0), linear-gradient(45deg, transparent 5px, #ffffff 0);
        background-size: 10px 10px;
        background-position: left bottom;
    }

    .status-indicator {
        width: 10px;
        height: 10px;
        background-color: var(--accent-green);
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        box-shadow: 0 0 10px var(--accent-green);
    }

    /* Coffee Steam Animation */
    .steam-container {
        position: relative;
        height: 80px;
        width: 80px;
        margin-bottom: 20px;
    }
    .steam-line {
        position: absolute;
        bottom: 0;
        width: 4px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        animation: steam 3s infinite linear;
    }
    .steam-line:nth-child(1) { left: 25px; animation-delay: 0.2s; }
    .steam-line:nth-child(2) { left: 40px; animation-delay: 0.8s; height: 50px; }
    .steam-line:nth-child(3) { left: 55px; animation-delay: 0.5s; }

    @keyframes steam {
        0% { transform: translateY(0) scaleY(0.8); opacity: 0; }
        20% { opacity: 0.5; }
        50% { transform: translateY(-20px) scaleY(1.2) translateX(4px); opacity: 0.8; }
        80% { opacity: 0.3; }
        100% { transform: translateY(-40px) scaleY(0.5) translateX(-4px); opacity: 0; }
    }
</style>
@endsection

@section('content')
<input type="hidden" id="terminal-id" value="{{ $terminal->id }}">

<!-- Fullscreen Layout Wrapper -->
<div class="container-fluid d-flex flex-column justify-content-between p-4 flex-grow-1">
    
    <!-- Header Indicator -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-cpu text-gold me-2 fs-4"></i>
            <span class="fw-bold tracking-wide">NVCoffee Display</span>
        </div>
        <div class="glass-card px-3 py-2 rounded-pill fs-7 d-flex align-items-center">
            <span class="status-indicator"></span>
            <span class="text-secondary small">{{ $terminal->name }} - Connected</span>
        </div>
    </div>

    <!-- MAIN DISPLAY SCREEN -->
    <div class="row align-items-stretch flex-grow-1 g-4 mb-4">
        
        <!-- Welcome Screen (Idle) -->
        <div class="col-12 text-center d-flex flex-column align-items-center justify-content-center h-100 fade-in-up {{ $cart->items->count() > 0 ? 'd-none' : '' }}" id="welcome-screen">
            <div class="steam-container">
                <div class="steam-line"></div>
                <div class="steam-line"></div>
                <div class="steam-line"></div>
                <i class="bi bi-cup-hot text-gold" style="font-size: 5rem; position: absolute; bottom: -10px; left: 16px;"></i>
            </div>
            <h1 class="fw-extrabold text-white mb-2" style="font-size: 3.5rem;">NVCoffee</h1>
            <p class="fs-4 text-gold mb-5">Premium Craft Coffee & Bakery</p>
            
            <div class="glass-card p-4 rounded-4" style="max-width: 500px;">
                <h4 class="fw-bold text-white mb-1"><i class="bi bi-chat-heart text-danger me-2"></i> Selamat Datang!</h4>
                <p class="text-secondary mb-0">Silakan lakukan pemesanan di meja kasir. Pesanan Anda akan langsung tampil pada layar ini.</p>
            </div>
        </div>

        <!-- Cart Screen (Shopping state) -->
        <div class="col-12 h-100 fade-in-up {{ $cart->items->count() > 0 ? '' : 'd-none' }}" id="cart-screen">
            <div class="row h-100 g-4">
                <!-- Branding Card (Left) -->
                <div class="col-lg-6">
                    <div class="brand-section">
                        <i class="bi bi-emoji-smile text-gold mb-3" style="font-size: 4rem;"></i>
                        <h2 class="text-white fw-bold display-5 mb-3">Pesanan Anda</h2>
                        <p class="text-secondary fs-5" style="max-width: 400px;">Silakan tinjau produk yang ditambahkan kasir di sebelah kanan.</p>
                        
                        <div class="glass-card p-3 rounded-3 mt-4 text-start w-100" style="max-width: 400px;">
                            <div class="d-flex align-items-center text-gold fs-7 fw-semibold">
                                <i class="bi bi-shield-check me-2"></i> JAMINAN KESEGARAN BIJI KOPI
                            </div>
                            <small class="text-secondary d-block mt-1">Setiap gelas diekstrak langsung dari 100% biji kopi Arabika pilihan yang baru dipanggang.</small>
                        </div>
                    </div>
                </div>
                
                <!-- Bill/Cart Items (Right) -->
                <div class="col-lg-6">
                    <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="fw-bold text-white mb-4 border-bottom border-secondary pb-3">
                                <i class="bi bi-receipt me-2 text-gold"></i> Rincian Belanja
                            </h4>
                            
                            <!-- Cart Scrollable List -->
                            <div class="custom-scrollbar pr-2" id="cart-items-list" style="max-height: calc(100vh - 420px); overflow-y: auto;">
                                @foreach($cart->items as $item)
                                    <div class="d-flex justify-content-between align-items-start mb-3 py-2 border-bottom border-secondary-subtle">
                                        <div style="flex: 1;">
                                            <h5 class="mb-1 fw-bold text-white">{{ $item->menu->name }}</h5>
                                            <small class="text-secondary">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                                            @if($item->note)
                                                <div class="mt-1">
                                                    <small class="text-warning"><i class="bi bi-chat-text"></i> {{ $item->note }}</small>
                                                </div>
                                            @endif
                                            @if($item->options && $item->options->count() > 0)
                                                <div class="mt-1">
                                                    @foreach($item->options as $option)
                                                        <small class="text-info d-block">+ {{ $option->name }} (x{{ $option->pivot->quantity }}) - Rp {{ number_format($option->pivot->price, 0, ',', '.') }}</small>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-end ms-3">
                                            <span class="fw-bold text-white">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Invoice Subtotal Summary -->
                        <div class="pt-4 border-top border-secondary">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fs-6">Subtotal</span>
                                <span class="fw-bold" id="cart-subtotal">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fs-6">Diskon</span>
                                <span class="fw-bold text-danger" id="cart-discount">- Rp {{ number_format($cart->discount, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary">
                                <span class="text-secondary fs-6">Pajak (10%)</span>
                                <span class="fw-bold" id="cart-tax">Rp {{ number_format($cart->tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-4 fw-bold text-white">Grand Total</span>
                                <span class="fs-3 fw-bold text-gold" id="cart-total">Rp {{ number_format($cart->grand_total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Screen (QRIS/Cash/Debit/Transfer state) -->
        <div class="col-12 h-100 fade-in-up d-none" id="payment-screen">
            <div class="row h-100 g-4">
                <!-- Instructions / QR Area (Left) -->
                <div class="col-lg-6">
                    <div class="brand-section" id="payment-instruction-container">
                        <!-- QRIS Mode View -->
                        <div id="qris-payment-view" class="d-none">
                            <div class="qris-code mb-3 bg-white p-3">
                                <img id="qris-image" src="" alt="QRIS Code" class="img-fluid">
                            </div>
                            <h4 class="text-white fw-bold">Scan QRIS Untuk Membayar</h4>
                            <p class="text-secondary small mb-0 px-4">Mendukung GoPay, OVO, Dana, LinkAja, BCA, ShopeePay & M-Banking lainnya</p>
                        </div>
                        
                        <!-- Cash Mode View -->
                        <div id="cash-payment-view" class="d-none">
                            <i class="bi bi-wallet2 text-gold mb-3" style="font-size: 5rem;"></i>
                            <h3 class="text-white fw-bold">Silakan Bayar Tunai</h3>
                            <p class="text-secondary fs-5 px-4">Serahkan uang tunai Anda kepada kasir untuk memproses kembalian.</p>
                            <div class="glass-card p-4 rounded-3 mt-4 text-start w-100" style="max-width: 400px; margin: 0 auto;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-secondary">Total</span>
                                    <span class="fw-bold text-white" id="cash-display-total">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-secondary">Uang Bayar</span>
                                    <span class="fw-bold text-gold" id="cash-display-paid">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-secondary">Kembalian</span>
                                    <span class="fw-bold text-success" id="cash-display-change">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Debit Mode View -->
                        <div id="debit-payment-view" class="d-none">
                            <i class="bi bi-credit-card-2-front text-gold mb-3" style="font-size: 5rem;"></i>
                            <h3 class="text-white fw-bold">Gesek atau Tap Kartu Debit</h3>
                            <p class="text-secondary fs-5 px-4">Gunakan kartu Debit Anda pada mesin EDC di meja kasir.</p>
                        </div>

                        <!-- Transfer Mode View -->
                        <div id="transfer-payment-view" class="d-none">
                            <i class="bi bi-bank text-gold mb-3" style="font-size: 5rem;"></i>
                            <h3 class="text-white fw-bold">Menunggu Transfer</h3>
                            <p class="text-secondary fs-5 px-4">Silakan transfer ke rekening toko dan konfirmasi pembayaran kepada kasir.</p>
                        </div>
                    </div>
                </div>

                <!-- Price summary (Right) -->
                <div class="col-lg-6">
                    <div class="glass-card p-5 h-100 d-flex flex-column justify-content-center text-center">
                        <span class="text-secondary fs-5 mb-2">TOTAL TAGIHAN</span>
                        <h1 class="text-gold fw-extrabold mb-4" id="payment-grand-total" style="font-size: 4rem;">Rp 0</h1>
                        <div class="p-3 bg-dark rounded-4 mb-4" style="border: 1px solid var(--glass-border);">
                            <span class="text-secondary small d-block mb-1">NO. INVOICE</span>
                            <span class="fw-bold fs-5 text-white" id="payment-invoice">-</span>
                        </div>
                        <div class="pulse-text text-secondary">
                            <span class="spinner-border spinner-border-sm text-gold me-2" role="status"></span>
                            Menunggu konfirmasi kasir...
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Screen (Completed state) -->
        <div class="col-12 text-center d-flex flex-column align-items-center justify-content-center h-100 fade-in-up d-none" id="success-screen">
            <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 5.5rem;"></i>
            <h1 class="fw-bold text-white mb-2">Terima Kasih</h1>
            <p class="text-secondary fs-5 mb-5">Pesanan Sedang Diproses</p>
            
            <!-- Receipt Paper -->
            <div class="receipt-paper text-start mb-4">
                <div class="text-center mb-3">
                    <h5 class="fw-bold mb-0">NVCoffee Receipt</h5>
                    <small class="text-muted" id="receipt-invoice">-</small>
                </div>
                <hr style="border-top: 2px dashed #cbd5e1;">
                
                <div id="receipt-items" class="mb-4">
                    <!-- Dynamically populated via JS -->
                </div>
                
                <hr style="border-top: 2px dashed #cbd5e1;">
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Pembayaran</span>
                    <span class="fw-bold" id="receipt-total">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Pajak (10%)</span>
                    <span class="fw-bold" id="receipt-tax">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small" id="receipt-method-label">Uang Diterima</span>
                    <span class="fw-bold" id="receipt-paid">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3" id="receipt-change-row">
                    <span class="text-muted small">Kembalian</span>
                    <span class="fw-bold text-success" id="receipt-change">Rp 0</span>
                </div>
                <div class="text-center mt-3">
                    <small class="text-muted text-uppercase tracking-wider fs-8 fw-semibold">Silakan Ambil Struk Fisik & Pesanan Anda</small>
                </div>
            </div>
            
            <p class="text-secondary small mt-3"><i class="bi bi-info-circle me-1"></i> Layar akan kembali otomatis dalam beberapa saat.</p>
        </div>

    </div>

    <!-- Footer Copyright -->
    <div class="text-center py-2 border-top border-secondary">
        <span class="text-secondary small">NVCoffee System &copy; {{ date('Y') }} - Realtime Display via Reverb</span>
    </div>

</div>
@endsection

@section('scripts')
<!-- Load Customer Client Logic JS -->
@vite(['resources/js/customer.js'])
@endsection
