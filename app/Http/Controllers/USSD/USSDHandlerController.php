<?php

namespace App\Http\Controllers\USSD;

use App\Http\Controllers\Controller;
use App\Models\Code;
use App\Models\Customer;
use App\Models\Dealer;
use App\Models\InMessage;
use App\Models\OutMessage;
use App\Models\Payment;
use App\Models\Staff;
use App\Models\Transaction;
use App\Models\USSDSessionData;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class USSDHandlerController extends Controller
{
    use HelperTrait;
    public $WITHDRAW_INIT_BALANCE = 1000;

    public function handler(Request $request)
    {
        Log::info("Request: " . $request);
        //Receive USSD Request body
        $data = $request->all();

        $sessionId = $data['sessionId'];
        $phoneNumber = substr($data['phoneNumber'], 1); //remove + from phone number
        $input = $data['text'] ?? '';

        //Check if sessionId exists
        $check_session = $this->checkIfSessionExists($sessionId);

        if (!$check_session) {
            //Create new session
            $session = $this->recordSessionData($sessionId, $phoneNumber, $input, 'start', null, 'start', 'start', 'start');

            $checkIfUserExists = $this->checkIfUserExists($phoneNumber);
            if (!$checkIfUserExists) {
                //Create new user
                $response = "CON Welcome to the Plascon Painters Program. Please enter your full name";
                $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'registration', 'enter_name');
                return $response;
            } else {
                if ($checkIfUserExists->wallet_category == 'dealer') {
                    $dealer = Dealer::where('dealer_phone', $phoneNumber)->first();
                    if ($dealer->status == 'pending') {
                        return "END Your Plascon Painter Program account is still pending approval. You will receive a message once it is approved \n";
                    }
                    $response = "CON Welcome to Plascon Painters Program \n";
                    $response .= "1. Check Balance \n";
                    $response .= "2. Transfer Quantity \n";
                    $response .= "3. Register Sub dealer \n";

                    $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'dealer', 'start');
                    return $response;
                } elseif ($checkIfUserExists->wallet_category == 'customer') {
                    //Check if user is approved
                    $user = $this->checkCustomerStatus($phoneNumber);
                    if ($user->status == 'pending') {
                        return "END Your account is still pending approval. Please try again later \n";
                    } else {
                        $response = "CON Welcome to Plascon Painters Program \n";
                        $response .= "1. Check Balance \n";
                        $response .= "2. Submit Code \n";
                        $response .= "3. Withdraw Funds \n";
                        $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'customer', 'start');
                        return $response;
                    }
                } elseif ($checkIfUserExists->wallet_category == 'staff') {
                    //Check if staff is active
                    $staff = Staff::where('staff_phone', $phoneNumber)->first();
                    if ($staff->status != 'active') {
                        return "END Your Plascon Painter Program account is not active. Speak to your supervisor to have it approved \n";
                    }
                    $response = "CON Welcome to Plascon Painters Program \n";
                    $response .= "1. Check Balance \n";
                    $response .= "2. Transfer Units \n";

                    $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'staff', 'start');
                    return $response;
                } else {
                    $response = "END Error occurred. Please try again later \n";
                    return $response;
                }

            }
        } else {
            $latestSessionRecord = $this->getLatestSessionRecord($sessionId);
            $level = $latestSessionRecord->level;

            if ($level == 'registration') {
                $position = $latestSessionRecord->position;
                switch ($position) {
                    case 'enter_name':
                        $response = $this->manageRegistrationName($latestSessionRecord, $phoneNumber, $input);
                        break;
                    case 'enter_district':
                        $response = $this->manageRegistrationDistrict($latestSessionRecord, $phoneNumber, $input);
                        break;
                    case 'enter_area':
                        $response = $this->manageRegistrationArea($latestSessionRecord, $phoneNumber, $input);
                        break;
                    default:
                        $response = "END Unknown selection, please try again later \n";
                        break;
                }
                return $response;
            } elseif ($level == 'dealer') {
                $position = $latestSessionRecord->position;
                switch ($position) {
                    case 'start':
                        if ($input == '1') {
                            $checkIfUserExists = $this->checkIfUserExists($phoneNumber);
                            $response = "END Your Plascon Painters Program balance is " . $checkIfUserExists->accessible_balance . " units. Thank you for selling Plascon products \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'dealer', 'balance_check');
                            return $response;
                        } elseif ($input == '2') {
                            $response = "CON Please enter the phone number of the person you want to transfer products to \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'dealer', 'transfer_points');
                            return $response;
                        } elseif ($input == '3') {
                            $response = "CON Please enter sub dealer business name \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'dealer', 'register_sub_dealer');
                            return $response;
                        } else {
                            return "END Unknown selection, please try again later \n";
                        }
                        break;
                    case 'transfer_points':
                        $paramValue = explode("*", $input);
                        if ($paramValue[1] == '' || !is_numeric($paramValue[1])) {
                            return "CON Please enter a correct phone number";
                        } else {
                            $phone = $this->formatPhoneNumber($paramValue[1]);
                            $checkNumber = $this->checkIfUserExists($phone);
                            if ($checkNumber) {
                                $dealer = $this->checkIfUserExists($phoneNumber);
                                $response = "CON You current products balance is $dealer->accessible_balance , how much would you like to transfer to $phone \n";
                                $this->recordSessionData($sessionId, $phoneNumber, 'receiver', $phone, 'dealer', $response, 'dealer', 'redeem_points');
                                return $response;
                            } else {
                                return "END The number you entered is not registered on the Kansai Plascon Painters Program. Please try again later \n";
                            }
                        }
                        break;
                    case 'redeem_points':
                        $paramValue = explode("*", $input);
                        if ($paramValue[2] == '' || !is_numeric($paramValue[2])) {
                            return "CON Please enter a correct amount of points";
                        } else {
                            //Check if user has enough points
                            $checkIfUserExists = $this->checkIfUserExists($phoneNumber);
                            if ($checkIfUserExists->accessible_balance < $paramValue[2]) {
                                return "END You do not have enough points to transfer. Your current balance is $checkIfUserExists->accessible_balance \n";
                            } else {
                                $receiver = $this->getUSSDSessionDataByParam($sessionId, 'receiver');
                                $response = $this->makeWalletTransaction($phoneNumber, $paramValue[2], $phoneNumber, $receiver);
                                $this->recordSessionData($sessionId, $phoneNumber, 'points', $paramValue[2], 'dealer', $response, 'dealer', 'transfer_points');
                                return $response;
                            }
                        }
                        break;
                    case 'register_sub_dealer':
                        $paramValue = explode("*", $input);
                        if ($paramValue[1] == '' || !is_string($paramValue[1])) {
                            return "CON Please enter a correct business name";
                        } else {
                            $response = "CON Please enter the phone number of the sub dealer \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'business_name', $paramValue[1], 'dealer', $response, 'dealer', 'register_sub_dealer_phone');
                            return $response;
                        }
                        break;
                    case 'register_sub_dealer_phone':
                        $paramValue = explode("*", $input);
                        if ($paramValue[2] == '') {
                            return "CON Please enter a correct phone number";
                        } else {
                            //Check if user exists
                            $checkNumber = $this->checkIfNumberExistsInWallet($paramValue[2]);
                            if ($checkNumber) {
                                return "END The number you entered is already registered on the Plascon Painters Program. Please consider using another phone number \n";
                            }
                            $response = "CON Please enter the district of the sub dealer \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone', $paramValue[2], 'dealer', $response, 'dealer', 'register_sub_dealer_district');
                            return $response;
                        }
                        break;
                    case 'register_sub_dealer_district':
                        $paramValue = explode("*", $input);
                        if ($paramValue[3] == '' || !is_string($paramValue[3])) {
                            return "CON Please enter a correct district name";
                        } else {
                            $response = "CON Please enter the area of the sub dealer \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'district', $paramValue[3], 'dealer', $response, 'dealer', 'register_sub_dealer_area');
                            return $response;
                        }
                        break;
                    case 'register_sub_dealer_area':
                        $paramValue = explode("*", $input);
                        if ($paramValue[4] == '' || !is_string($paramValue[4])) {
                            return "CON Please enter a correct area name";
                        } else {
                            $response = "END Thank you for registering the sub dealer on the Plascon Painters Program. We will send you a message once the sub dealer profile is approved \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'area', $paramValue[4], 'dealer', $response, 'dealer', 'finish');
                            //Register Sub Dealer
                            $this->registerSubDealer($sessionId, $phoneNumber);
                            return $response;
                        }
                        break;
                    default:
                        return "END Unknown selection, please try again later \n";
                        break;
                }
            } elseif ($level == 'staff') {
                $position = $latestSessionRecord->position;
                switch ($position) {
                    case 'start':
                        if ($input == '1') {
                            $balance = $this->getStaffBalance($phoneNumber);
                            $response = "END Your shop participating products quantity balance is " . $balance->accessible_balance . ". Thank you for selling Plascon products \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'staff', 'balance_check');
                            return $response;
                        } elseif ($input == '2') {
                            $response = "CON Please enter the phone number of the person you want to transfer quantity to \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'staff', 'transfer_points');
                            return $response;
                        } else {
                            return "END Unknown selection, please try again later \n";
                        }
                        break;
                    case 'transfer_points':
                        $paramValue = explode("*", $input);
                        if ($paramValue[1] == '') {
                            return "CON Please enter a correct phone number";
                        } else {
                            $phone = $this->formatPhoneNumber($paramValue[1]);
                            $checkNumber = $this->checkIfUserExists($phone);
                            if ($checkNumber) {
                                $balance = $this->getStaffBalance($phoneNumber);
                                $response = "CON You current products balance is $balance->accessible_balance , how much quantity would you like to transfer to $phone \n";
                                $this->recordSessionData($sessionId, $phoneNumber, 'receiver', $phone, 'staff', $response, 'staff', 'redeem_points');
                                return $response;
                            } else {
                                return "END The number you entered is not registered on the Plascon Painters Program. Please try again later \n";
                            }
                        }
                        break;
                    case 'redeem_points':
                        $paramValue = explode("*", $input);
                        if ($paramValue[2] == '' || !is_numeric($paramValue[2])) {
                            return "CON Please enter a correct amount of points";
                        } else {
                            //Check if user has enough points
                            $checkIfUserExists = $this->getStaffBalance($phoneNumber);
                            if ($checkIfUserExists->accessible_balance < $paramValue[2]) {
                                return "END You do not have enough points to transfer. Your current balance is $checkIfUserExists->accessible_balance units \n";
                            } else {
                                $receiver = $this->getUSSDSessionDataByParam($sessionId, 'receiver');
                                $response = $this->makeStaffWalletTransaction($phoneNumber, $paramValue[2], $receiver);
                                $this->recordSessionData($sessionId, $phoneNumber, 'points', $paramValue[2], 'staff', $response, 'staff', 'transfer_points');
                                return $response;
                            }
                        }
                        break;
                    default:
                        return "END Unknown selection, please try again later \n";
                        break;
                }
            } elseif ($level == 'customer') {
                $position = $latestSessionRecord->position;
                switch ($position) {
                    case 'start':
                        if ($input == '1') {
                            $checkIfUserExists = $this->checkIfUserExists($phoneNumber);
                            $response = "END Your Plascon Painters Program balance is " . $checkIfUserExists->wallet_balance . " ugx. Buy and submit more vouchers to increase your points. \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'customer', 'start');
                            return $response;
                        } elseif ($input == '2') {
                            $response = "CON Please enter the voucher code \n";
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'customer', 'submit_voucher');
                            return $response;
                        } elseif ($input == '3') {
                            //$response = "CON Enter amount to redeem \n";
                            $checkIfUserExists = $this->checkIfUserExists($phoneNumber);
                            if ($checkIfUserExists->wallet_balance == 0) {
                                $response = "END Your Plascon Painters Program balance is " . $checkIfUserExists->wallet_balance . " ugx. Buy and submit more vouchers to increase your points. \n";
                            } else {
                                $response = "END Your Plascon Painters Program balance is " . $checkIfUserExists->wallet_balance . " ugx. This will be sent to your phone on " . date('jS F Y', strtotime('first day of next month')) . " \n";
                            }
                            $this->recordSessionData($sessionId, $phoneNumber, 'phone_number', $phoneNumber, 'start', $response, 'customer', 'redeem_points');
                            return $response;
                        } else {
                            return "END Unknown selection, please try again later \n";
                        }
                        break;
                    case 'submit_voucher':
                        if ($input == '' || !is_string($input)) {
                            return "CON Please enter a correct voucher code";
                        } else {
                            //Validate voucher code
                            $paramValue = explode("*", $input);
                            $response = $this->validateVoucherCode($sessionId, $phoneNumber, $paramValue[1]);
                            $this->recordSessionData($sessionId, $phoneNumber, 'voucher_code', $paramValue[1], 'customer', $response, 'customer', 'submit_voucher');
                            return $response;
                        }
                        break;
                    case 'redeem_points':
                        $paramValue = explode("*", $input);
                        if ($paramValue[1] == '' || !is_numeric($paramValue[1])) {
                            $response = "CON Please enter a correct amount of points";
                            return $response;
                        } else {
                            //Withdraw from customer wallet
                            $response = $this->withdrawFromWallet($sessionId, $phoneNumber, $paramValue[1]);
                            $this->recordSessionData($sessionId, $phoneNumber, 'redeem_amount', $paramValue[1], 'customer', $response, 'redeem', 'finish');
                            return $response;
                        }
                        break;
                }

            } else {
                return "END Unknown selection, please try again later \n";
            }

        }
    }

    private function checkIfSessionExists(mixed $sessionId)
    {
        $check = USSDSessionData::where('session_id', $sessionId)->first();
        return $check ? true : false;
    }

    /************************
     * RECORD SESSION DATA
     */
    private function recordSessionData(mixed $sessionId, mixed $phoneNumber, mixed $param_name, mixed $input, mixed $inSelection, mixed $response, mixed $level, mixed $position)
    {
        return USSDSessionData::create([
            'session_id' => $sessionId,
            'phone_number' => $phoneNumber,
            'param_name' => $param_name,
            'param_value' => $input,
            'in_selection' => $inSelection,
            'response' => $response,
            'level' => $level,
            'position' => $position
        ]);
    }

    private function getUSSDSessionDataByParam(mixed $sessionId, mixed $paramName)
    {
        $session = USSDSessionData::where(['session_id' => $sessionId, 'param_name' => $paramName])->first();
        return $session->param_value;
    }

    private function checkIfUserExists(mixed $phoneNumber)
    {
        $user = Wallet::where('wallet_identifier', $phoneNumber)->first();
        return !$user ? false : $user;
    }

    private function getLatestSessionRecord(mixed $sessionId)
    {
        return USSDSessionData::where('session_id', $sessionId)->latest('id')->first();
    }

    private function manageRegistrationName($session, mixed $phoneNumber, mixed $input): string
    {
        if ($input == '' || !is_string($input)) {
            $response = "CON Please enter a correct name";
            return $response;
        } else {
            $response = "CON Please enter your home district name";
            $this->recordSessionData($session->session_id, $phoneNumber, 'name', $input, 'registration', $response, 'registration', 'enter_district');
            return $response;
        }
    }

    private function manageRegistrationDistrict($session, mixed $phoneNumber, mixed $input): string
    {
        if ($input == '' || !is_string($input)) {
            $response = "CON Please enter a correct district name";
            return $response;
        } else {
            $response = "CON Please enter your home village name";
            //Split input string by *
            $paramValue = explode("*", $input);
            $this->recordSessionData($session->session_id, $phoneNumber, 'district', $paramValue[1], 'registration', $response, 'registration', 'enter_area');
            return $response;
        }
    }

    private function manageRegistrationArea($session, mixed $phoneNumber, mixed $input): string
    {
        if ($input == '' || !is_string($input)) {
            $response = "CON Please enter a correct area name";
            return $response;
        } else {
            $response = "END Thank you for registering on the Plascon Painters Program. We will send you a message once your profile is approved \n";
            $paramValue = explode("*", $input);
            $this->recordSessionData($session->session_id, $phoneNumber, 'area', $paramValue[2], 'registration', $response, 'registration', 'finish');
            //Register Painter
            $this->registerPainter($session->session_id);
            return $response;
        }
    }

    private function registerPainter($sessionId): void
    {
        $name = $this->getUSSDSessionDataByParam($sessionId, 'name');
        $phoneNumber = $this->getUSSDSessionDataByParam($sessionId, 'phone_number');
        $area = $this->getUSSDSessionDataByParam($sessionId, 'area');
        $district = $this->getUSSDSessionDataByParam($sessionId, 'district');

        DB::transaction(function () use ($name, $phoneNumber, $area, $district, $sessionId) {
            $customer = Customer::create([
                'name' => $name,
                'msisdn' => $phoneNumber,
                'session_id' => $sessionId,
                'location' => $area,
                'district' => $district,
                'status' => 'pending',
                'password' => bcrypt('1234'),
                'otp' => '1234'
            ]);

            $wallet = Wallet::create([
                'user_reference' => $customer->id,
                'wallet_identifier' => $phoneNumber,
                'customer_id' => $customer->id,
                'balance' => 0,
                'status' => 'active'
            ]);
            //Send SMS to customer
//            $message = "Your Kansai Plascon Painters Program account has been created. Download our app on " . env('SHORT_URL') . " or dial " . env('USSD_CODE') . " to access your account.";
//            OutMessage::create([
//                'message' => $message,
//                'to' => $phoneNumber,
//                'in_message_id' => Str::uuid(),
//                'status' => 'pending'
//            ]);
        });
    }

    private function makeWalletTransaction($initiator, float|int|string $input, mixed $phoneNumber, $receiver): string
    {
        $receiver = $this->checkIfUserExists($receiver);
        $dealer = $this->checkIfUserExists($initiator);
        $receiverWallet = Wallet::where('wallet_identifier', $receiver->wallet_identifier)->first();

        //Reduce dealer balance and increase receiver balance
        $dealer->accessible_balance -= $input;
        if ($dealer->save()) {
            $message = "You have successfully transferred " . $input . " products to " . $receiver->wallet_identifier . ". Your balance is now " . $dealer->accessible_balance . " Thank you";
            //Dealer Message
//            OutMessage::create([
//                'message' => $message,
//                'to' => $dealer->wallet_identifier,
//                'in_message_id' => Str::uuid(),
//                'status' => 'pending'
//            ]);
            //Credit receiver wallet
            if ($receiver->wallet_category == 'dealer') {
                $receiverWallet->accessible_balance += $input;
            } else {
                $receiverWallet->accessible_balance += $input;
            }

            Transaction::create([
                'transaction_reference' => Str::uuid(),
                'user_reference' => $receiver->user_reference,
                'initiator' => $dealer->user_reference,
                'transaction_type' => 'transfer',
                'transaction_amount' => $input,
                'transaction_description' => 'Transfer to painter',
                'transaction_params' => json_encode(['initiator' => $dealer->wallet_identifier, 'receiver' => $receiver->wallet_identifier]),
                'transaction_status' => 'success',
                'reason' => 'Transfer to painter',
            ]);

            if ($receiverWallet->save()) {
                //Get dealer name
                $dealerDetails = Dealer::where('dealer_phone', $initiator)->first();
                //Receiver Message
//                OutMessage::create([
//                    'message' => "You have received ".$input." products in your Plascon Painters Program account from ".$dealerDetails->dealer_name.". Thank you",
//                    'to' => $receiverWallet->wallet_identifier,
//                    'in_message_id' => Str::uuid(),
//                    'status' => 'pending'
//                ]);

            }
            return "END " . $message;

        }

        return "END Error occurred. Please try again later \n";
    }

    private function validateVoucherCode(mixed $sessionId, mixed $phoneNumber, string $input): string
    {
        //Check if voucher code exists
        $inMessage = InMessage::create([
            'message' => $input,
            'from' => $phoneNumber,
            'link_id' => $sessionId,
            'status' => 'Pending'
        ]);

        $voucher = Code::where('code', $input)->first();
        if (!$voucher) {
            $inMessage->status = 'Invalid';
            $inMessage->save();
            return "END The voucher code you entered is invalid. Please double check voucher codes and try again later \n";
            //TODO: Monitor invalid voucher codes from that number and blacklist if more than 3 in an hour
        } else {
            //Check if voucher has been used
            if ($voucher->status == 1) {
                $inMessage->status = 'Used';
                $inMessage->save();
                return "END The voucher code you entered has already been used. Please buy our products to get a new voucher from the dealer \n";
                //TODO: Monitor used voucher codes from that number and blacklist if more than 3 in an hour
            } else {
                $customer = $this->checkIfUserExists($phoneNumber);

                $inMessage->status = 'Valid';
                $inMessage->save();

                //Check if user has accessible_balance equivalent to the voucher points
                //if ($customer->accessible_balance >= 1) {
                DB::transaction(function () use ($customer, $voucher) {
                    //Update voucher status
                    $voucher->status = 1;
                    $voucher->redeemed_at = now();
                    $voucher->redeemed_by = $customer->user_reference;
                    $voucher->save();

                    //Credit customer wallet
                    $customer->wallet_balance += $voucher->points;
                    //$customer->accessible_balance -= 1; //Quantity of products
                    $customer->save();
                });

                return "END You have successfully redeemed " . $voucher->points . " Ugx. Thank you for using Plascon products \n";
                // } else {
                //     return "END Your account balance is insufficient. Please reach out to the dealer where you purchased the paint to transfer points to your account. Your code remains valid \n";
                // }


            }
        }


    }

    private function withdrawFromWallet(mixed $sessionId, mixed $phoneNumber, float|int|string $input): string
    {
        $customer = $this->checkIfUserExists($phoneNumber);
        //Check if user has enough points
        if ($customer->wallet_balance < $input) {
            return "END You do not have enough money in your wallet to redeem. Your current balance is $customer->wallet_balance Ugx \n";
        } elseif ($customer->wallet_balance < $this->WITHDRAW_INIT_BALANCE) {
            return "END You cannot withdraw from your wallet. You need at least $this->WITHDRAW_INIT_BALANCE in your wallet to access your program balance\n";
        } else {
            $wallet = Wallet::where('wallet_identifier', $phoneNumber)->first();
            $wallet->wallet_balance -= $input;
            if ($wallet->save()) {
                //record transaction in Payments
                $payment = new Payment;
                $payment->phone = $phoneNumber;
                $payment->amount = $input;
                $payment->status = 'Pending';
                $payment->transaction_id = Str::uuid();
                $payment->description = 'Payment from Kansai Plascon';
                $payment->save();

                $message = "You have successfully redeemed " . $input . " Ugx. Your balance is now " . $wallet->wallet_balance . " ugx. You still have " . $wallet->accessible_balance . " vouchers to redeem. Thank you choosing Plascon";

                //Customer Message
//                OutMessage::create([
//                    'message' =>$message,
//                    'to' => $customer->wallet_identifier,
//                    'in_message_id' => Str::uuid(),
//                    'status' => 'pending'
//                ]);
            }
            return "END " . $message . "\n";
        }

    }

    private function registerSubDealer(mixed $sessionId, mixed $phoneNumber)
    {

        $businessName = $this->getUSSDSessionDataByParam($sessionId, 'business_name');
        $phone = $this->formatPhoneNumber($this->getUSSDSessionDataByParam($sessionId, 'phone'));
        $district = $this->getUSSDSessionDataByParam($sessionId, 'district');
        $area = $this->getUSSDSessionDataByParam($sessionId, 'area');

        $dealer = Wallet::where('wallet_identifier', $phoneNumber)->first();

        DB::transaction(function () use ($businessName, $phone, $area, $district, $dealer) {
            //Create sub dealer (dealer category)
            $sub = Dealer::create([
                'dealer_name' => $businessName,
                'dealer_code' => null,
                'dealer_location' => $area,
                'dealer_district' => $district,
                'dealer_phone' => $phone,
                'dealer_email' => null,
                'status' => 'pending',
                'registered_by' => $dealer->user_reference,
                'category' => 'sub-dealer',
                'parent_dealer' => $dealer->user_reference,
            ]);
            //Create dealer wallet
            Wallet::create([
                'user_reference' => $sub->id,
                'wallet_category' => 'dealer',
                'wallet_identifier' => $sub->dealer_phone,
                'wallet_balance' => 0,
                'accessible_balance' => 0,
            ]);

            //Send SMS to dealer
            $message = "Your Plascon Painters Program dealer account has been created. Download our app on " . env('APP_URL') . " or dial " . env('USSD_CODE') . " to access your account.";
            //Create OutMesssage
            OutMessage::create([
                'message' => $message,
                'to' => $sub->dealer_phone,
                'in_message_id' => time(),
                'status' => 'Pending'
            ]);

            return "END Sub dealer registered successfully. We will send you a message once the sub dealer profile is approved \n";
        });

        return "END Error occurred. Please try again later \n";
    }

    private function getStaffBalance(string $phoneNumber)
    {
        $staff = Staff::where('phone_number', $phoneNumber)->first();
        if ($staff) {
            $dealer = Dealer::where('id', $staff->dealer_id)->first();
            return $dealer->wallet;
        }
        return "END Unknown staff member. Please use another phone number \n";
    }

    private function makeStaffWalletTransaction(string $initiator, float|int|string $input, $receiver): string
    {
        $receiver = $this->checkIfUserExists($receiver);
        $dealer = $this->getStaffBalance($initiator);
        $init = $this->checkIfUserExists($initiator);
        $receiverWallet = Wallet::where('wallet_identifier', $receiver->wallet_identifier)->first();

        //Reduce dealer balance and increase receiver balance
        $dealer->accessible_balance -= $input;
        if ($dealer->save()) {
            $message = "You have successfully transferred " . $input . " products to " . $receiver->wallet_identifier . ". Your balance is now " . $dealer->accessible_balance . " products. Thank you";
            //Dealer Message
//            OutMessage::create([
//                'message' => $message,
//                'to' => $dealer->wallet_identifier,
//                'in_message_id' => Str::uuid(),
//                'status' => 'pending'
//            ]);
            //Credit receiver wallet
            $receiverWallet->accessible_balance += $input;
            $receiverWallet->save();

            Transaction::create([
                'transaction_reference' => Str::uuid(),
                'user_reference' => $receiver->user_reference,
                'initiator' => $dealer->user_reference,
                'transaction_type' => 'transfer',
                'transaction_amount' => $input,
                'transaction_description' => 'Transfer of products to ' . $receiver->wallet_identifier,
                'transaction_params' => json_encode(['initiator' => $initiator, 'receiver' => $receiver->wallet_identifier]),
                'transaction_status' => 'success',
                'reason' => 'Transfer to painter',
            ]);

            /*if($receiverWallet->save()){
                //Get dealer name
                $dealerDetails = Dealer::where('dealer_phone', $initiator)->first();
                //Receiver Message
                OutMessage::create([
                    'message' => "You have received ".$input." ugx from ".$dealerDetails->dealer_name.". Thank you",
                    'to' => $receiverWallet->wallet_identifier,
                    'in_message_id' => Str::uuid(),
                    'status' => 'pending'
                ]);

            }*/
            return "END " . $message;
        }
        return "END Error occurred. Please try again later \n";
    }

    private function checkCustomerStatus(string $phoneNumber)
    {
        return Customer::where('msisdn', $phoneNumber)->first();

    }

    private function checkIfNumberExistsInWallet(string $int)
    {
        $phone = $this->formatPhoneNumber($int);
        return Wallet::where('wallet_identifier', $phone)->first();
    }
}


