<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use AfricasTalking\SDK\AfricasTalking;
use App\Models\OutMessage;
use Illuminate\Support\Facades\Log;

class SendMessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:sendsms';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS to customers';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $username = env('AT_USERNAME');
        $apiKey = env('AT_API_KEY');
        $AT = new AfricasTalking($username, $apiKey);

        // Get the SMS service
        $sms = $AT->sms();

        // Get out messages that are pending and send them
        $outMessages = OutMessage::where('status', 'Pending')->orderBy('id', 'desc')->limit(50)->get();
        foreach ($outMessages as $outMessage) {
            $outMessage->status = 'sending';
            $outMessage->save();

            $recipients = '+' . $outMessage->to;
            $from = 'PLASCON';
            $message = $outMessage->message;

            try {
                $result = $sms->send([
                    'to' => $recipients,
                    'message' => $message,
                    'from' => $from,
                ]);

                $outMessage->status = 'Sent';
                $outMessage->save();

            } catch (\Exception $e) {
                $this->error('Error: ' . $e->getMessage());
                $outMessage->status = 'Failed';
                $outMessage->save();
            }
        }
        return self::SUCCESS;
    }
}
