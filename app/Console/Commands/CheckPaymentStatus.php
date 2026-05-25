<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckPaymentStatus extends Command
{
    use HelperTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:check-payment-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check Payment Status from Payment API Channel';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //Get records from payments table where status is sent and was updated in the last 5 minutes
        $payments = Payment::where('status', 'Sent')
            ->where('updated_at', '>=', Carbon::now()->subMinutes(2))
            ->get();

        foreach ($payments as $payment) {
            //Call Payment API Channel to check payment status
            $this->checkPaymentStatus($payment->provider_ref_id, $payment->id,$payment->transaction_id);
        }

    }

    private function checkPaymentStatus($provider_ref_id, $id,$transaction_id)
    {
        $headers = [
            'Content-Type:application/json',
            'Authorization:'.$this->getEtheroneToken(),
        ];
        $data = [
            'transactionID' => $transaction_id,
        ];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => env('ETHERONE_API_URL').'payout/enquiry',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>json_encode($data),
            CURLOPT_HTTPHEADER => $headers,
        ));
        $response = curl_exec($curl);

        $response = json_decode($response);

        print_r($response);
        if($response->code =='200' && $response->transaction->status != 'PENDING'){
            //Successfully Got to the Etherone system and got a response
            if($response->transaction->status == 'SUCCESS') {
                //Update payment status
                $payment = Payment::find($id);
                $payment->status = 'Success';
                $payment->save();
            }
            else{
                $payment = Payment::find($id);
                $payment->status = 'Failed';
                $payment->provider_reason = $response->transaction->message;
                $payment->save();
            }
        }
        elseif(in_array($response->code,[500,404,401])){
            //Failed Check status
            $payment = Payment::find($id);
            $payment->status = 'Failed';
            $payment->provider_reason = $response->message;
            $payment->save();
        }
        elseif ($response->code =='203'){
            //Possible Duplicate
            $payment = Payment::find($id);
            $payment->status = 'Failed';
            $payment->provider_reason = 'Duplicate: '.$response->message;
            $payment->save();
        }
        else{
            //Transaction is still in processing state
        }
        return;

    }
}
