<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Payment;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Flutterwave\Util\Currency;
use Illuminate\Support\Facades\Http;
use const http\Client\Curl\Versions\CURL;

class MakePayment extends Command
{
    use HelperTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:make-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public $airtelURL = 'https://openapiuat.airtel.africa/'; //Sandbox
    //public $airtelURL = 'https://openapi.airtel.africa/'; //Production



    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //Get pending payments
        $payments = Payment::where('status', 'pending')->orderBy('id','desc')->limit(5)->get();
        foreach ($payments as $payment) {
            $payment->status = 'Processing';
            $payment->save();
            //Call Payment API Channel
            //$this->payWithAirtel($payment->phone,$payment->amount,$payment->transaction_id,$payment->id);
            $this->payWithEtherone($payment->phone,$payment->amount,$payment->transaction_id);
        }

        return Command::SUCCESS;
    }

private function payWithEtherone($phone, $amount, $transaction_id)
    {
        $msisdn = $phone;
        $transactionID = $transaction_id;
        $data = $msisdn."&".$transactionID."&".$amount;

        $path = '/var/www/kansai-loyalty/public/keys/Etherone/private_key.pem';

        //Load your private key
        $privateKey = openssl_pkey_get_private(file_get_contents($path));
        // Step 3: Sign the data
        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        // Step 4: Encode the signature
        $encodedSignature = base64_encode($signature);

        $data = [
            'msisdn' => $msisdn,
            'amount' => (float)$amount,
            'transactionID' => $transactionID,
            'narration' => 'Payment from Plascon',
            'signature' => $encodedSignature,
        ];
       $headers = [
            'Content-Type:application/json',
            'Authorization:'.$this->getEtheroneToken(),
        ];


         $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => env('ETHERONE_API_URL').'payout/request',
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

        $api_response = json_decode($response);
        print_r($api_response);

        curl_close($curl);
        if($api_response->code == 201) {

            $payment = Payment::where('transaction_id',$transaction_id)->first();
            $payment->status = 'Sent';
            $payment->provider = 'Etherone';
            $payment->provider_ref_id = $api_response->transactionID;
            $payment->provider_reason = null;
            $payment->provider_transaction_time = Carbon::now('Africa/Kampala', 'en')->format('Y-m-d H:i:s');
            $payment->save();
        }
        else{
            $payment = Payment::where('transaction_id',$transaction_id)->first();
            $payment->status = 'Failed';
            $payment->provider = 'Etherone';
            $payment->provider_ref_id = null;
            $payment->provider_reason = $api_response->message;
            $payment->save();
        }


    }
    function getNetwork($phone)
    {
        $phone = substr($phone, 0, 3);
        switch ($phone) {
            case '070'||'074'||'075':
                return 'Airtel';
                break;
            default:
                return 'MTN';
                break;
        }
    }

    private function payWithAirtel($phone, $amount, $transaction_id, $id)
    {

        //Get Airtel Token
        $token = $this->getAirtelToken();

        $url = $this->airtelURL . 'standard/v1/cashout/';
        $data = [
            "subscriber" => ["msisdn" => $phone],
            "transaction" => ["amount" => $amount, "id" => $id],
            "additional_info" => ["key" => "reason", "value" => "Payment from Plascon Painters Program"],
            "reference" => $transaction_id,
        ];

        $headers = array(
            'Content-Type' => 'application/json',
            'Accept' => '*/*',
            'X-Country' => 'UG',
            'X-Currency' => 'UGX',
            'Authorization' => $token,
        );
        $response = Http::withHeaders($headers)->get($url, json_encode($data));
        $api_response = json_decode($response);
        return $api_response;

    }

    private function getAirtelToken()
    {
        $clientId = getenv('AIRTEL_CLIENT_ID');
        $clientSecret = getenv('AIRTEL_CLIENT_SECRET');
        $redirectUrl = getenv('AIRTEL_REDIRECT_URL');

        $data = [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'grant_type' => 'client_credentials',
        ];
        $headers = [
            'Content-Type: application/json',
        ];
        $response = Http::withHeaders($headers)->post($this->airtelURL.'auth/oauth2/token', $data);
        $response = json_decode($response);
        dd($response);
        return $response->token_type.' '.$response->access_token;
    }






}
