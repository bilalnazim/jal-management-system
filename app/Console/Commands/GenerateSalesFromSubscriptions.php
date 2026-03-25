<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SubscriptionList;
use App\Models\Sales;
use App\Models\Items;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateSalesFromSubscriptions extends Command
{
    protected $signature = 'subscriptions:generate-sales';
    protected $description = 'Generate sales from active subscriptions';

//   public function handle()
// {
//     try {
//         // Sirf 1 active subscription uthayein taake loop chale
//         $sub = \App\Models\SubscriptionList::where('status', 'active')->first();

//         if ($sub) {
//             // Dummy Data Entry
//             \App\Models\Sales::create([
//                 'customer_id'      => 92, // Dummy ID
//                 'item_id'          => "4",  // Dummy ID
//                 'buying_qty'       => 1,
//                 'unit_price'       => 100,
//                 'buying_price'     => 100,
//                 'total_amount'     => 100,
//                 'payment'          => 'cash',
//                 'status'           => 'pending',
//                 'address'          => 'Testing Cron Job',
//                 'note'             => 'Test Record Created at ' . now(),
//                 'transaction_date' => \Carbon\Carbon::now(),
//             ]);

//             Log::info("✅ Cron Testing: Dummy record created successfully!");
//             $this->info("Success: Dummy record created!");
//         } else {
//             Log::warning("⚠️ Cron Testing: No active subscription found to trigger test.");
//         }
//     } catch (\Exception $e) {
//         Log::error("❌ Cron Testing Error: " . $e->getMessage());
//     }
// }

public function handle()
{
    $now = \Carbon\Carbon::now();
    $todayName = strtolower($now->format('l'));
    $dayOfMonth = $now->day;

    $subscriptions = \App\Models\SubscriptionList::where('status', 'active')->get();
    $count = 0;

    foreach ($subscriptions as $sub) {

        $shouldGenerate = false;

        if ($sub->frequency === 'daily') {
            $shouldGenerate = true;
        } elseif ($sub->frequency === 'weekly' && strtolower($sub->day_of_week) === $todayName) {
            $shouldGenerate = true;
        } elseif ($sub->frequency === 'monthly' && (int)$sub->day_of_month === $dayOfMonth) {
            $shouldGenerate = true;
        }

        if (!$shouldGenerate) continue;

        try {
            // Duplicate Check
            $alreadyExists = \App\Models\Sales::where('customer_id', $sub->customer_id)
                ->where('item_id', $sub->item_id)
                ->whereDate('transaction_date', \Carbon\Carbon::today())
                ->exists();

            if ($alreadyExists) continue;

            $item = \App\Models\Items::find($sub->item_id);
            if (!$item) continue;

            $customer = \App\Models\Customer::find($sub->customer_id);
            if (!$customer) continue;

            $totalAmount = $item->sale_price * $sub->buying_quantity;

            // Defaults
            $paymentType = 'cash';
            $jalCardExpense = 0;
            $cashAmount = $totalAmount;

            // 🔹 JalCard Logic
            if ($sub->payment_type === 'jal_card') {

                $jalCard = \App\Models\JalCard::where('customer_id', $sub->customer_id)->first();

                if ($jalCard && $jalCard->amount > 0) {

                    if ($jalCard->amount >= $totalAmount) {
                        // Full JalCard
                        $jalCardExpense = $totalAmount;
                        $cashAmount = 0;
                        $paymentType = 'jal_card';

                        $jalCard->amount -= $totalAmount;
                    } else {
                        // Partial JalCard + Cash
                        $jalCardExpense = $jalCard->amount;
                        $cashAmount = $totalAmount - $jalCard->amount;
                        $paymentType = 'cash';

                        $jalCard->amount = 0;
                    }

                    $jalCard->save();
                }
            }

            \App\Models\Sales::create([
                'customer_id'        => $sub->customer_id,
                'item_id'            => $sub->item_id,
                'buying_qty'         => $sub->buying_quantity,
                'unit_price'         => $item->sale_price,
                'buying_price'       => $item->sale_price,
                'total_amount'       => $totalAmount,
                'payment'            => $paymentType,
                'jal_card_expense'   => $jalCardExpense,
                'cash_amount'        => $cashAmount,
                'status'             => '0',
                'address'            => $sub->address,
                'note'               => "Auto-generate ({$sub->frequency})",
                'transaction_date'   => now(),
                'created_by'         => $customer->created_by,
            ]);

            $count++;

        } catch (\Exception $e) {
            \Log::error("Cron Error for Sub ID {$sub->id}: " . $e->getMessage());
        }
    }

    $this->info("Success: {$count} sales generated with JalCard logic!");
}


}