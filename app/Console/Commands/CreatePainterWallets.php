<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Wallet;
use Illuminate\Console\Command;

class CreatePainterWallets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:painter-wallets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create wallets for painters';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //Get all painters
        $painters = Customer::all();
        foreach ($painters as $painter){
            //Create wallet for each painter
            Wallet::create([
                'user_reference' => $painter->id,
                'wallet_category' => 'customer',
                'wallet_identifier' => $painter->msisdn,
                'wallet_balance' => 0,
                'accessible_balance' => 0,
                'status' => 'active',
            ]);
        }
        return Command::SUCCESS;
    }
}
