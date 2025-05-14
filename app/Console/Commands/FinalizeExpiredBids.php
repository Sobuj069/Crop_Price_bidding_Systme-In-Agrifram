<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log; 
use App\Models\Product;
use App\Models\BiddingHistory;

class FinalizeExpiredBids extends Command
{
    protected $signature = 'finalize:expired-bids';
    protected $description = 'Finalize expired bids and store them in bidding history.';

    public function handle()
    {
        $expiredProducts = Product::where('end_time', '<', now())
            ->whereDoesntHave('biddingHistory')
            ->with('bids')
            ->get();

        foreach ($expiredProducts as $product) {
            try {
                $highestBid = $product->bids->sortByDesc('bid_amount')->first();

                BiddingHistory::create([
                    'product_id' => $product->id,
                    'winner_id' => $highestBid?->buyer_id,
                    'final_bid_amount' => $highestBid?->bid_amount,
                ]);

                Log::info("Bidding finalized for product ID {$product->id}");
            } catch (\Exception $e) {
                Log::error("Failed to finalize bid for product ID {$product->id}: " . $e->getMessage());
            }
        }

        $this->info('Expired bids finalized successfully.');
    }
}
