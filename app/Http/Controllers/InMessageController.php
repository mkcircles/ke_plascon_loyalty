<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InMessage;
use App\Models\OutMessage;
use App\Models\Code;
use App\Models\Customer;
use AfricasTalking\SDK\AfricasTalking;

use Illuminate\Support\Str;

class InMessageController extends Controller
{
    /*************MESSAGE TEMPLATES*********/
    public $invalidCodeMessage = "Thanks for participating in the Plascon Loyalty Program. This code is invalid. Please check the scratch card and try again or contact your Plascon agent";
    public $alreadyUsedMessage = 'Thanks for participating in the Plascon Loyalty Program. This code has already been captured. Try another one or contact your local Plascon agent.';

    public function receiveMessage(Request $request)
    {
        $received = $request->all()['SMSMessageData'];
        $data = $received['Messages'][0];

        $message = $data['text'];
        $from = substr($data['from'], 1);
        $linkId = $data['linkId'];

        $inMessage = InMessage::create([
            'message' => $message,
            'from' => $from,
            'link_id' => $linkId,
            'status' => 'received',
        ]);

        //Check if customer is registered
        $client = $this->registerNewClient($from);

        if(Str::lower($inMessage->message) == 'points'){
            $status = 'Valid';
            $message = 'Thanks for participating in the Plascon Loyalty Program. You have '.$client->points.' points.';
        }
        else{
            //Check if the shared code is valid and send a message back to the customer
            $codeCheck = Code::where('code', $inMessage->message)->first();
            if($codeCheck){
                //Check if the code has been redeemed
                if($codeCheck->status == 'redeemed'){
                    //Send a message to the customer that the code has been redeemed
                    $message = $this->alreadyUsedMessage;
                    $status = 'Used';
                }
                else{
                    //Send a message to the customer that the code is valid
                    $message = 'Thanks for participating in the Plascon Loyalty Program. Your code is valid. You have earned '.$codeCheck->points.' points.';
                    $status = 'Valid';
                    //Add points to the customer's account
                    if($this->updateClientPoints($codeCheck->points, $client->id)){
                        //Update the code status to redeemed
                        $codeCheck->status = 1;
                        $codeCheck->redeemed_at = now();
                        $codeCheck->redeemed_by = $client->id;
                        $codeCheck->save();
                    }

                }
            }
            else{
                //Send a message to the customer that the code is invalid
                $message = $this->invalidCodeMessage;
                $status = 'Invalid';
            }
        }

        //Updateb the inMessage status
        $inMessage->status = $status;
        $inMessage->save();

        //Create OutMesssage
        $outMessage = OutMessage::create([
            'message' => $message,
            'to' => $inMessage->from,
            'in_message_id' => $inMessage->link_id,
            'status' => 'Pending'
        ]);

        //Send the message
        $this->SendOutMessage($outMessage->to, $outMessage->message, $outMessage->id);

    }

    public function updateClientPoints($points, $id)
    {
        //Get the client using the from number
        $client = Customer::find($id);
        $client->points = $client->points + $points;
        return $client->save()? true : false;
    }

    private function SendOutMessage($msisdn, $message, $linkId)
    {
        $username = env('AT_USERNAME');
        $apiKey = env('AT_API_KEY');
        $AT = new AfricasTalking($username, $apiKey);

        $sms = $AT->sms();
        // Set the numbers you want to send to in international format
        $recipients = '+' . $msisdn;

        // Set your shortCode or senderId
        $from = 'Plascon';

        try {
            // Thats it, hit send and we'll take care of the rest
            $result = $sms->send([
                'to' => $recipients,
                'message' => $message,
                'from' => $from,
            ]);

            //Update the outMessage status
            $outMessage = OutMessage::where('id', $linkId)->first();
            $outMessage->status = 'Sent';
            $outMessage->processed_at = now();
            $outMessage->save();

        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }


    public function registerNewClient($phone)
    {
        //Check if the client exists
        $client = Customer::where('msisdn', $phone)->first();
        if($client){
            return $client;
        }else{
            //Register the client
            $client = Customer::create([
                'name' => '',
                'msisdn' => $phone,
                'location' => '',
                'password' => '',
                'points' => 0
            ]);
        }
        return $client;
    }
}
