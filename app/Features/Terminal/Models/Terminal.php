<?php

namespace App\Features\Terminal\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Features\Sales\Models\Cart;
use App\Features\Sales\Models\Order;

class Terminal extends Model
{
    protected $fillable = ['name', 'slug', 'status'];

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
