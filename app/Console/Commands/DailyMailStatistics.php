<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\InMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class DailyMailStatistics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:dailystats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //Get customers registered today
        $customers = Customer::whereDate('created_at', Carbon::today())->count();
        //Get inmessages sent today
        $inMessages = InMessage::whereDate('created_at', Carbon::today())->count();
        //Get Payments sent out today
        $payments = InMessage::whereDate('created_at', Carbon::today())
                    ->where('message', 'like', '%paid%')->count();


        return Command::SUCCESS;
    }
}
