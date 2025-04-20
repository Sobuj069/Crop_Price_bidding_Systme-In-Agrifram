<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['farmer_id', 'name', 'description', 'starting_price', 'current_price', 'end_time'];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id'); // Assuming Farmers are stored in the Users table
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }
}
