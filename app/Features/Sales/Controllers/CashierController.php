<?php

namespace App\Features\Sales\Controllers;

use App\Features\Sales\Services\CartService;
use App\Models\MenuCategory;
use App\Http\Requests\Cashier\SetTerminalRequest;
use Illuminate\Http\Request;

class CashierController extends BaseSalesController
{
    public function __construct(private CartService $cartService) {}

    public function selectTerminal()
    {
        $terminals = \App\Features\Terminal\Models\Terminal::where('status', 'active')->get();
        return view('cashier.select-terminal', compact('terminals'));
    }

    public function setTerminal(SetTerminalRequest $request)
    {
        session(['terminal_id' => $request->terminal_id]);

        return redirect()->route('cashier.index');
    }

    public function index()
    {
        $terminal = $this->getTerminal();
        $cart = $this->cartService->getCartForTerminal($terminal);
        $cart->load('items.menu', 'items.options');
        $categories = MenuCategory::active()->ordered()->get();

        return view('cashier.index', [
            'terminal' => $terminal,
            'cart' => $cart,
            'categories' => $categories
        ]);
    }
}
