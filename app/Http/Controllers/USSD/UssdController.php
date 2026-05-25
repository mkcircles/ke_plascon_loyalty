<?php

namespace App\Http\Controllers\USSD;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Session;
use App\Models\Code;
use App\Models\OutMessage;
use App\Models\InMessage;
use App\Models\Payment;
use Illuminate\Support\Str;


class UssdController extends Controller
{

    public function UssdHandler(Request $request){
        $response = "";
        $sessionId   = $request["sessionId"];
        $serviceCode = $request["serviceCode"];
        $phoneNumber = ltrim($request["phoneNumber"],'+');
        $text        = $request["text"];

        //Check Session ID Exists
    }


    /*********************************************
     * OLD CODE
     *******************************************/

    public function UssdProcessor(Request $request)
    {
        $response = "";
        $sessionId   = $request["sessionId"];
        $serviceCode = $request["serviceCode"];
        $phoneNumber = ltrim($request["phoneNumber"],'+');
        $text        = $request["text"];

        //Check if phone number is registered
        $user = $this->checkCustomer($phoneNumber);
        if($user){
            //Check if user is approved
            if($user->status == 'approved'){
                //Check how many session writes
                $sessionCount = Session::where('session_id', $sessionId)->count();
                if($sessionCount == 0){ //First time
                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Main", 'init', null);
                    $response  = "CON Welcome to plascon Painter Loyalty Program. \n";
                    $response .= "1. Submit Voucher \n";
                    $response .= "2. Check Points \n";
                    $response .= "3. Redeem Points \n";
                }
                else{
                    $serviceCheck = Session::where('session_id', $sessionId)
                        ->whereIn('service_name',['Voucher','Check','Redeem'])
                        ->latest('id')->first();
                    if(!$serviceCheck){ //Register service Name
                        if($text == "1"){
                            $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Voucher", 'init', null);
                            $response  = "CON Please Enter your voucher code \n";
                        }
                        elseif($text == "2"){
                            $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Check", 'init', null);
                            //Check customer points and return
                            $response  = "END Your current balance is ".$user->points."ugx. Thank you for choosing Kansai Plascon products. \n";
                        }
                        elseif($text == "3"){
                            $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'init', null);
                            //Check customer's balance and if its less that 10,000 inform them of insufficient balance
                            if($user->points < 10000){
                                $response  = "END Your current balance is ".$user->points." shs. You need to reach 10,000 shs to redeem. \n";
                            }
                            else{
                                $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'amount', null);
                                $response  = "CON How much would you like to withdraw? Money will be sent to your mobile money \n";
                            }

                        }
                        else{
                            $response  = "END Invalid option selected \n";
                        }
                    }else{
                        if($serviceCheck->service_name == 'Voucher'){
                            if($serviceCheck->text == 'init'){
                                $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Voucher", 'code', $text);
                                //Check submited voucher code. If valid, update points and return
                                $response = 'END '.$this->checkSubmittedVoucher($text, $phoneNumber,$sessionId);
                            }
                        }
                        elseif ($serviceCheck->service_name == 'Redeem') {
                            if($serviceCheck->text == 'amount'){
                                $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'payment', $text);
                                //check if entered amount is a number and not above customer points
                                if(!is_numeric($text)){
                                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'amount', null);
                                    $response = 'END Invalid amount entered. Please try again \n';
                                }
                                //Check if entered amount is greater than 10000 and less than customer points
                                elseif($text < 10000){
                                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'amount', null);
                                    $response = 'END The amount you entered is less than the minimum amount of 10,000 ugx. Please try again \n';
                                }
                                elseif($text > $user->points){
                                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'amount', null);
                                    $response = "END The value you entered is greater than your available balance. Your current balance is ".$user->points." ugx. \n";
                                }
                                else{
                                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Redeem", 'payment', $text);
                                    //record transaction in Payments
                                    $payment = new Payment;
                                    $payment->phone = $phoneNumber;
                                    $payment->amount = $text;
                                    $payment->status = 'Pending';
                                    $payment->transaction_id = Str::uuid();
                                    $payment->description = 'Payment from Kansai Plascon';
                                    $payment->save();

                                    //Reduce customer balance by entered amount
                                    $user->points = $user->points - $text;
                                    $user->save();

                                    $response = "END We have initiated a payment of ".$text." to your phone number. Thank you for choosing Kansai Plascon products \n";
                                }

                            }
                        }
                        else{
                            $response  = "END Invalid option selected \n";
                        }
                    }

                }
            }
            elseif($user->status == 'declined'){
                $response  = "END Your profile has been declined. Please contact us to know why \n";
            }
            else{
                $response  = "END Sorry, your profile is still pending approval by our back office. You will receive a message once this is done. \n";
            }
        }
        else{
            //Check how many session writes
            $sessionCount = Session::where('session_id', $sessionId)->count();
            if($sessionCount == 0){ //First time
                $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'init', null);
                $response  = "CON Welcome to plascon Painter Loyalty Program. \n";
                $response .= "Please Enter your name \n";
            }
            elseif($sessionCount == 1){ //Second time
                //check if text is a string
                if(!is_string($text)){
                    //$this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'name', null);
                    $response  = "CON Invalid name entered. Please try again \n";
                }else{
                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'name', $text);
                    $response  = "CON Please Enter your district of residence \n";
                }
            }
            elseif($sessionCount == 2){ //Third time
                //check if text is a string
                if(!is_string($text)) {
                    //$this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'district', null);
                    $response = "CON Invalid district entered. Please try again \n";
                }else{
                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'district', $text);
                    $response  = "CON Please Enter your area of residence \n";
                }
            }
            elseif($sessionCount == 3){ //Forth time
                //check if text is a string
                if(!is_string($text)) {
                    //$this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'area', null);
                    $response = "CON Invalid area entered. Please try again \n";
                }else{
                    $this->registerSessionData($sessionId, $serviceCode, $phoneNumber, "Register", 'area', $text);
                    //Register Customer
                    $this->registerCustomer($phoneNumber, $sessionId);
                    $response  = "END Thank you for registering on the Plascon Loyalty Program. We will send you a message once your profile is approved \n";
                }
            }
        }

        // Echo the response back to the API
        header('Content-type: text/plain');
        echo $response;
    }

    public function checkCustomer($phoneNumber)
    {
        //Check if phone number is registered
        $user = Customer::where('msisdn', $phoneNumber)->first();
        if ($user) {
            return $user;
        } else {
            return false;
        }
    }

    public function registerCustomer($phoneNumber, $sessionId)
    {
        $name = Session::where('session_id', $sessionId)
            ->where('service_name','Register')
            ->where('text','name')
            ->first();
        $area = Session::where('session_id', $sessionId)
            ->where('service_name','Register')
            ->where('text','area')
            ->first();
        $areaManagement = explode('*', $area->data);
        $customer = Customer::create([
            'name' => $name->data,
            'msisdn' => $phoneNumber,
            'session_id' => $sessionId,
            'location' => $areaManagement[2],
            'district' => $areaManagement[1],
            'status' => 'pending',
            'password' => bcrypt('1234'),
            'otp' => '1234'
        ]);

        //Create wallet for customer
        $wallet = Wallet::create([
            'user_reference' => $customer->id,
            'wallet_category' => 'customer',
            'wallet_identifier' => $customer->msisdn,
            'wallet_balance' => 0,
            'accessible_balance' => 0,
            'status' => 'pending'
        ]);
    }

    private function registerSessionData($sessionId, $serviceCode, $phoneNumber, $serviceName, $text=null, $data = null){
        //Save session data
        $session = new Session();
        $session->session_id = $sessionId;
        $session->service_code = $serviceCode;
        $session->phone_number = $phoneNumber;
        $session->service_name = $serviceName;
        $session->text = $text;
        $session->data = $data;
        $session->save();

        return;
    }

    public function checkSubmittedVoucher($voucherCode, $phoneNumber,$sessionId)
    {
        //Check if voucher code exits in codes
        //change voucher code to uppercase
        $voucher = explode('*', $voucherCode);
        $voucher_check = strtoupper($voucher[1]);
        //Check if voucher_check is set
        if(!isset($voucher_check)){
            return 'Invalid voucher code entered. Please try again';
        }

        //Create InMesssage
        $inMessage = InMessage::create([
            'message' => $voucher_check,
            'from' => $phoneNumber,
            'link_id' => $sessionId,
            'status' => 'Pending'
        ]);

        $code = Code::where('code',$voucher_check)->first();
        if($code){
            //Check if code has been used
            if($code->status == 1){
                $inMessage->status = 'Used';
                $inMessage->save();
                return 'Thanks for participating in the Plascon Loyalty Program. This code has already been captured. Try another one or contact your local Plascon agent.';
            }
            else{
                //Check phone number in wallet and update wallet balance
                $wallet = Wallet::where('wallet_identifier', $phoneNumber)->first();
                if($wallet){
                    $wallet->wallet_balance = $wallet->wallet_balance + $code->points;
                    $wallet->accessible_balance = $wallet->accessible_balance - $code->points;
                    $wallet->save();

                    //Update code status
                    $code->status = 1;
                    $code->redeemed_at = now();
                    $code->redeemed_by = $wallet->user_reference;
                    $code->save();

                    $inMessage->status = 'Valid';
                    $inMessage->save();

                    //Create OutMesssage
                    $outMessage = OutMessage::create([
                        'message' => 'Thanks for participating in the Plascon Loyalty Program. You have been rewarded '. $code->points.' points. Your current points are '.$customer->points,
                        'to' => $phoneNumber,
                        'in_message_id' => $inMessage->id,
                        'status' => 'Pending'
                    ]);

                    return 'Thanks for participating in the Plascon Loyalty Program. You have been rewarded '. $code->points.' points. Your current points are '.$customer->points;

                }
                else{
                    //respond with error
                    return 'error';

                }



            }
        }
        else{
            $inMessage->status = 'Invalid';
            $inMessage->save();

            $outMessage = OutMessage::create([
                'message' => 'Thanks for participating in the Plascon Loyalty Program. This code is invalid. Please check the scratch card and try again or contact your Plascon agent',
                'to' => $phoneNumber,
                'in_message_id' => $inMessage->id,
                'status' => 'Pending'
            ]);

            return 'Thanks for participating in the Plascon Loyalty Program. This code is invalid. Please check the scratch card and try again or contact your Plascon agent';
        }
    }
}
