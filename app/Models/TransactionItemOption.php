<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItemOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_item_id',
        'menu_option_id',
        'option_name',
        'option_price',
    ];

    protected $casts = [
        'option_price' => 'decimal:2',
    ];

    public function transactionItem()
    {
        return $this->belongsTo(TransactionItem::class);
    }

    public function menuOption()
    {
        return $this->belongsTo(MenuOption::class);
    }
}
