<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Features\Sales\Controllers\CashierController;
use App\Features\Sales\Controllers\CartController;
use App\Features\Sales\Controllers\CheckoutController;
use App\Features\CustomerDisplay\Controllers\CustomerDisplayController;
use App\Features\Catalog\Controllers\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuOptionController;
use App\Http\Controllers\TransactionController;

// Authentication Routes
Route::get('/login', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isCashier()) {
            return redirect()->route('cashier.select_terminal');
        }
    }

    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isCashier()) {
            return redirect()->route('cashier.select_terminal');
        }

        return redirect()->route('login');
    }

    $credentials = request()->only('email', 'password');

    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();

        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isCashier()) {
            return redirect()->route('cashier.select_terminal');
        }

        return redirect()->route('login');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
})->name('login.attempt');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// 1. Customer Display (Publicly accessible by terminal slug - no auth required)
Route::get('/customer-display/{terminal_slug}', [CustomerDisplayController::class, 'show'])->name('customer.display');

// 2. Admin Routes (Protected by Admin Middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    
    // Menu Management Routes
    Route::resource('menu', MenuController::class);
    Route::patch('menu/{menu}/quick-update', [MenuController::class, 'quickUpdate'])->name('menu.quick-update');
    
    // Menu Option Management Routes
    Route::resource('menu-option', MenuOptionController::class);

    // User Management Routes
    Route::resource('users', UserController::class);
});

// 3. Cashier Terminal Selection (Protected by Cashier Middleware)
Route::middleware(['auth', 'cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/select-terminal', [CashierController::class, 'selectTerminal'])->name('select_terminal');
    Route::post('/select-terminal', [CashierController::class, 'setTerminal'])->name('set_terminal');
});

// 4. Cashier POS Main Screen & Actions (Protected by VerifyTerminalSession + Cashier)
Route::middleware(['auth', 'cashier', 'verify.terminal'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [CashierController::class, 'index'])->name('index');
    
    // Catalog API for dynamic loading
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/menu-options', [ProductController::class, 'menuOptions'])->name('menu-options.index');
    
    // Cart AJAX Endpoints
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/update-note/{item}', [CartController::class, 'updateNote'])->name('cart.update-note');
    Route::post('/cart/update-options/{item}', [CartController::class, 'updateOptions'])->name('cart.update-options');
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout/Payment AJAX Endpoints
    Route::post('/checkout/initiate-payment', [CheckoutController::class, 'initiatePayment'])->name('checkout.initiate_payment');
    Route::post('/checkout/complete-payment', [CheckoutController::class, 'completePayment'])->name('checkout.complete_payment');
    Route::post('/checkout/update-payment-amount', [CheckoutController::class, 'updatePaymentAmount'])->name('checkout.update_payment_amount');
});

// 5. Transaction Management Routes (Protected by auth)
Route::middleware(['auth'])->prefix('transactions')->name('transactions.')->group(function () {
    Route::post('/', [TransactionController::class, 'store'])->name('store');
    Route::post('{transaction}/items', [TransactionController::class, 'addItem'])->name('add-item');
    Route::post('items/{item}/quantity', [TransactionController::class, 'updateItemQuantity'])->name('update-quantity');
    Route::delete('items/{item}', [TransactionController::class, 'deleteItem'])->name('delete-item');
    Route::post('items/{item}/options', [TransactionController::class, 'addOptions'])->name('add-options');
    Route::post('{transaction}/discount', [TransactionController::class, 'applyDiscount'])->name('apply-discount');
    Route::post('{transaction}/complete', [TransactionController::class, 'complete'])->name('complete');
    Route::post('{transaction}/cancel', [TransactionController::class, 'cancel'])->name('cancel');
    Route::get('{transaction}', [TransactionController::class, 'show'])->name('show');
});
