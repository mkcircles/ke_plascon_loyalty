<?php

namespace Database\Seeders;

use App\Models\Dealer;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DealerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dealers = [

        ];

        foreach ($dealers as $dealer) {
            $dealer = Dealer::create($dealer);
            //Create wallet
            $wallet = Wallet::create([
                'user_reference' => $dealer->id,
                'wallet_category' => 'dealer',
                'wallet_identifier' => $dealer->dealer_phone,
                'wallet_balance' => 0,
                'accessible_balance' => 0,
            ]);
        }

    }
}
