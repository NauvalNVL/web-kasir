<?php

namespace App\Features\CustomerDisplay\Controllers;

use App\Http\Controllers\Controller;
use App\Features\Terminal\Models\Terminal;
use App\Features\Sales\Services\CartService;

class CustomerDisplayController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Show the customer display screen for the specified terminal.
     */
    public function show($terminalSlug)
    {
        $terminal = Terminal::where('slug', $terminalSlug)->where('status', 'active')->firstOrFail();
        
        $cart = $this->cartService->getCartForTerminal($terminal);
        $cart->load('items.menu', 'items.options');

        return view('customer.display', [
            'terminal' => $terminal,
            'cart' => $cart
        ]);
    }
}
