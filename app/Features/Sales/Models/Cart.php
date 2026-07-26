<?php

namespace App\Features\Sales\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Features\Terminal\Models\Terminal;

class Cart extends Model
{
    protected $fillable = [
        'terminal_id',
        'subtotal',
        'discount',
        'tax',
        'grand_total'
    ];

    protected $casts = [
        'subtotal'    => 'decimal:2',
        'discount'    => 'decimal:2',
        'tax'         => 'decimal:2',
        'grand_total' => 'decimal:2'
    ];

    public function terminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
