<?php

namespace App\Features\Sales\Controllers;

use App\Features\Sales\Models\CartItem;
use App\Features\Sales\Services\CartService;
use App\Features\Realtime\Events\CartCleared;
use App\Features\Realtime\Events\CartUpdated;
use App\Http\Requests\Cashier\AddCartItemRequest;
use App\Http\Requests\Cashier\ClearCartRequest;
use App\Http\Requests\Cashier\UpdateCartItemNoteRequest;
use App\Http\Requests\Cashier\UpdateCartItemOptionsRequest;
use App\Http\Requests\Cashier\UpdateCartItemRequest;
use Illuminate\Http\JsonResponse;

class CartController extends BaseSalesController
{
    public function __construct(private CartService $cartService) {}

    public function add(AddCartItemRequest $request): JsonResponse
    {
        $terminal = $this->getTerminal();
        $menu = \App\Models\Menu::findOrFail($request->menu_id);

        $this->cartService->addItem(
            $terminal,
            $menu,
            $request->quantity,
            $request->note,
            $request->options ?? []
        );
        $cart = $this->cartService->getCartForTerminal($terminal);

        broadcast(new CartUpdated($cart))->toOthers();

        return response()->json([
            'message' => 'Menu added to cart.',
            'cart' => $cart->load('items.menu', 'items.options')
        ]);
    }

    public function update(UpdateCartItemRequest $request, CartItem $item): JsonResponse
    {
        $this->cartService->updateItem(
            $item,
            $request->quantity,
            $request->discount ?? 0.00,
            $request->note,
            $request->options ?? []
        );
        $cart = $item->cart;

        broadcast(new CartUpdated($cart))->toOthers();

        return response()->json([
            'message' => 'Cart item updated.',
            'cart' => $cart->load('items.menu', 'items.options')
        ]);
    }

    public function updateNote(UpdateCartItemNoteRequest $request, CartItem $item): JsonResponse
    {
        $item->update(['note' => $request->note]);
        $cart = $item->cart;

        broadcast(new CartUpdated($cart))->toOthers();

        return response()->json([
            'message' => 'Note updated.',
            'cart' => $cart->load('items.menu', 'items.options')
        ]);
    }

    public function updateOptions(UpdateCartItemOptionsRequest $request, CartItem $item): JsonResponse
    {
        $this->cartService->updateItemOptions($item, $request->options ?? []);
        $cart = $item->cart;

        broadcast(new CartUpdated($cart))->toOthers();

        return response()->json([
            'message' => 'Options updated.',
            'cart' => $cart->load('items.menu', 'items.options')
        ]);
    }

    public function remove(CartItem $item): JsonResponse
    {
        $cart = $item->cart;
        $this->cartService->removeItem($item);

        broadcast(new CartUpdated($cart))->toOthers();

        return response()->json([
            'message' => 'Cart item removed.',
            'cart' => $cart->load('items.menu', 'items.options')
        ]);
    }

    public function clear(ClearCartRequest $request): JsonResponse
    {
        $terminal = $this->getTerminal();
        $this->cartService->clearCart($terminal);

        broadcast(new CartCleared($terminal->id))->toOthers();

        return response()->json([
            'message' => 'Cart cleared.',
            'cart' => $this->cartService->getCartForTerminal($terminal)->load('items.menu', 'items.options')
        ]);
    }
}
