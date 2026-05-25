<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class EtheroneController extends Controller
{
    public function callback(Request $request)
    {
        $response = json_decode($request->body());

        $payment = Payment::find($response->reqTransactionID);

        if($response->code =='200' && $response->transaction->status != 'PENDING'){
            //Successfully Got to the Etherone system and got a response
            if($response->transaction->status == 'SUCCESS') {
                //Update payment status
                $payment->status = 'Success';
                $payment->save();
            }
            else{
                $payment->status = 'Failed';
                $payment->provider_reason = $response->transaction->message;
                $payment->save();
            }
        }
        elseif(in_array($response->code,[500,404,401])){
            //Failed Check status
            $payment->status = 'Failed';
            $payment->provider_reason = $response->message;
            $payment->save();
        }
        elseif ($response->code =='203'){
            //Possible Duplicate
            $payment->status = 'Failed';
            $payment->provider_reason = 'Duplicate: '.$response->message;
            $payment->save();
        }
        else{
            //Transaction is still in processing state
        }
        return json_encode(['status'=>'Success','code'=>200]);

    }
}
