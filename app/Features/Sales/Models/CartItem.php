<?php

namespace App\Features\Sales\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Menu;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'menu_id',
        'quantity',
        'price',
        'discount',
        'subtotal',
        'note'
    ];

    protected $casts = [
        'price'    => 'decimal:2',
        'discount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer'
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\MenuOption::class, 'cart_item_options', 'cart_item_id', 'menu_option_id')
                    ->withPivot('price', 'quantity')
                    ->withTimestamps();
    }
}
