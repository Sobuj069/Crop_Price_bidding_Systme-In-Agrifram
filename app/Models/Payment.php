<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',        // ✅ Add this line
        'transaction_id',
        'amount',
        'status',
    ];
}
