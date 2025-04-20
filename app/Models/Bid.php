<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'buyer_id', 'bid_amount'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
// In Bid.php (Bid Model)
public function user()
{
    return $this->belongsTo(User::class, 'buyer_id'); // Use 'buyer_id' instead of 'user_id'
}

    
}
