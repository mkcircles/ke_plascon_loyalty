<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class TransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = ['256779887766', '256700000015', '256781456492'];

        foreach ($users as $user) {
            $rand = rand(1, 20);
            $wallet = Wallet::where('wallet_identifier', $user)->first();
            for ($i = 0; $i < $rand; $i++) {
                $amount = rand(1, 30) * 1000;
                Transaction::create([
                    'user_reference' => $wallet->user_reference,
                    'transaction_type' => 'withdrawal',
                    'transaction_reference' => time(),
                    'initiator' => 'system',
                    'transaction_amount' => $amount,
                    'transaction_description' => 'Withdrawal',
                    'transaction_params' => json_encode(['amount' => $amount]),
                    'transaction_status' => 'completed',
                    'reason' => 'Withdrawal',
                ]);
            }
        }
        Log::info('Transactions seeded successfully');
    }
}
