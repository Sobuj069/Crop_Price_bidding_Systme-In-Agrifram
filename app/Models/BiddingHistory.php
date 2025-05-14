<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiddingHistory extends Model
{
    protected $fillable = [
        'product_id',
        'winner_id',
        'final_bid_amount',
    ];

    // Relationships

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }
}
