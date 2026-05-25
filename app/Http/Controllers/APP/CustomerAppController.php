<?php

namespace App\Http\Controllers\APP;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\OneTimeAuth;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\OutMessage;
use App\Models\InMessage;
use App\Models\Code;
use App\Models\Feedback;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CustomerAppController extends Controller
{
    use HelperTrait;
    //
    public function registerCustomer(Request $request)
    {
        //Validate the request
        $input = $request->all();
        $validator = Validator::make($input, [
            'name' => 'required',
            'phone' => 'required',
            'location' => 'required',
            'district' => 'required',
            'group' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        //Check if the customer exists
        $customer = Customer::where('msisdn', $request->phone)->first();
        if ($customer) {
            return response()->json([
                'status' => 'success',
                'message' => 'Customer already exists',
                'data' => $customer,
            ]);
        } else {
            //Create the customer
            $otp = rand(11111, 99999);
            $phone = $this->formatPhoneNumber($request->phone);

            $customer_reg = Customer::create([
                'name' => $request->name,
                'msisdn' => $phone,
                'location' => $request->location,
                'district' => $request->district,
                'group' => $request->group,
                'otp' => $otp,
                'password' => bcrypt($otp),
            ]);

            //Create customer wallet
            $wallet = Wallet::create([
                'user_reference' => $customer_reg->id,
                'wallet_category' => 'customer',
                'wallet_identifier' => $phone,
                'wallet_balance' => 0,
                'accessible_balance' => 0,
                'status' => 'active',
            ]);

            //Save OTP in One Time Password table
            $reg = OneTimeAuth::create([
                'phone' => $wallet->wallet_identifier,
                'otp' => $otp,
                'status' => 'new',
                'auth_token' => md5($otp . $wallet->wallet_identifier),
                'auth_token_expiry' => Carbon::now()->addDays(3),
                'auth_token_status' => 'pending',
            ]);

            //SEND OTP SMS TO CUSTOMER
            OutMessage::create([
                'message' => 'Welcome to Kansai Plascon Loyalty Program. Please enter the following code: ' . $otp . ' to complete your registration',
                'to' => $phone,
                'in_message_id' => time(),
                'status' => 'Pending',
            ]);

            $customer = Customer::where('msisdn', $phone)->first();

            return response()->json([
                'status' => 'success',
                'message' => 'Customer created successfully',
                'otp' => (string) $otp,
                'data' => $customer,
            ]);
        }
    }

    public function validateOtp(Request $request)
    {
        //Validate the request
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'otp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        //Check if the customer exists
        $user = Wallet::where('wallet_identifier', $request->phone)->first();
        if ($user) {
            //Get one time auth record
            $auth = OneTimeAuth::where('phone', $request->phone)
                ->where('otp', $request->otp)
                ->where('status', 'new')
                ->first();
            if ($auth) {
                //Check if the auth token has expired
                if ($auth->auth_token_expiry < Carbon::now()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Auth token has expired',
                        'data' => null,
                    ]);
                } else {
                    //Update the auth token status
                    $auth->status = 'used';
                    $auth->auth_token_status = 'active';
                    $auth->save();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'OTP validated successfully',
                        'data' => $user,
                        'token' => $auth->auth_token,
                        'expiry' => $auth->auth_token_expiry,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid OTP',
                    'data' => null,
                ]);
            }

        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer does not exist',
                'data' => null,
            ]);
        }
    }

    public function setCustomerPassword(Request $request)
    {
        //Validate the request
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        //Check if the customer exists
        $customer = Wallet::where('wallet_identifier', $request->phone)->first();
        if ($customer) {
            //Update the customer password

            //Save OTP in One Time Password table
            $reg = OneTimeAuth::create([
                'phone' => $customer->wallet_identifier,
                'otp' => $request->password,
                'status' => 'used',
                'auth_token' => md5($request->password . $customer->wallet_identifier),
                'auth_token_expiry' => Carbon::now()->addDays(100),
                'auth_token_status' => 'active',
            ]);

            OutMessage::create([
                'to' => $request->phone,
                'message' => 'Your Kansai Plascon Loyalty Program password has been set to ' . $request->password . '. Please login to change your password',
                'status' => 'pending',
                'in_message_id' => time(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Password set successfully',
                'token' => $reg->auth_token,
                'expiry' => $reg->auth_token_expiry,
                'user' => $customer,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer does not exist',
                'data' => null,
            ]);
        }
    }

    public function resetCustomerPassword(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        //Check if the customer exists
        $customer = Customer::where('msisdn', $request->phone)->first();
        if ($customer) {
            //Update the customer password
            $otp = rand(11111, 99999);
            $customer->password = bcrypt($otp);
            $customer->otp = $otp;
            $customer->save();

            //SEND OTP SMS TO CUSTOMER
            OutMessage::create([
                'to' => $request->phone,
                'message' =>
                    'Your Kansai Plascon Loyalty Program password has been reset to ' .
                    $otp .
                    '. Please login to change your password',
                'status' => 'pending',
                'in_message_id' => time(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Password set successfully',
                'data' => $customer,
                'otp' => $otp,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer does not exist',
                'data' => null,
            ]);
        }
    }

    public function loginCustomer(Request $request)
    {
        //Validate the request
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        //Check if the customer exists
        $user = Wallet::where('wallet_identifier', $request->phone)->first();
        if ($user) {
            //Check in the one time auth table where phone number and password exists
            $auth = OneTimeAuth::where('phone', $request->phone)
                ->where('otp', $request->password)
                ->first();
            if ($auth) {
                //Check if the auth token has expired

                if (Carbon::now()->greaterThan(Carbon::parse($auth->auth_token_expiry))) {
                    $auth->status = 'used';
                    $auth->auth_token_status = 'expired';
                    $auth->save();

                    $new_otp = rand(11111, 99999);
                    OneTimeAuth::create([
                        'phone' => $user->wallet_identifier,
                        'otp' => $new_otp,
                        'status' => 'active',
                        'auth_token' => md5($new_otp . $user->wallet_identifier),
                        'auth_token_expiry' => Carbon::now()->addDays(100),
                        'auth_token_status' => 'active',
                    ]);

                    OutMessage::create([
                        'to' => $request->phone,
                        'message' => 'Your Kansai Plascon Loyalty Program login PIN has expired. Your new PIN is ' . $new_otp,
                        'status' => 'pending',
                        'in_message_id' => time(),
                    ]);


                    return response()->json([
                        'status' => 'error',
                        'message' => 'Auth token has expired',
                        'data' => null,
                    ]);
                } else {
                    //Update the auth token status
                    $auth->status = 'used';
                    $auth->auth_token_status = 'active';
                    $auth->save();

                    $user = Customer::where('msisdn', $request->phone)->first();

                    //Generate Auth Token
                    $auth_token = md5($user->wallet_identifier . $user->msisdn);

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Login successful',
                        'data' => $user,
                        'token' => $auth->auth_token,
                        'expiry' => $auth->auth_token_expiry,

                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid PIN, please try again',
                    'data' => null,
                ]);
            }

        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number does not exist',
                'data' => null,
            ]);
        }
    }



    public function validateVoucher(Request $request): JsonResponse
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'voucher' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        } else {
            //Register into in message table
            $InMessage = InMessage::create([
                'message' => $request->voucher,
                'from' => $request->phone,
                'link_id' => time(),
                'status' => 'received',
            ]);
            //Check if the customer exists
            $customer = Customer::where('msisdn', $request->phone)->first();
            if ($customer) {
                //Check if customer status is approved
                if ($customer->status != 'approved') {
                    return response()->json([
                        'status' => 'error',
                        'message' =>
                            'Your account is not yet approved. Please contact your administrator.',
                        'data' => null,
                    ]);
                } else {
                    //Check if the voucher exists
                    $code = Code::where('code', $request->voucher)->first();
                    if ($code) {
                        //Check if code has been used
                        if ($code->status == 1) {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'This code has already been captured.',
                                'data' => null,
                            ]);
                        } else {
                            //                            $customer->points = $customer->points + $code->points;
//                            $customer->save();

                            //Update code status
                            $code->status = 1;
                            $code->redeemed_at = now();
                            $code->redeemed_by = $customer->id;
                            $code->save();

                            //update in message status
                            $InMessage->status = 'valid';
                            $InMessage->save();

                            //Credit customer wallet
                            $wallet = Wallet::where('wallet_identifier', $request->phone)->first();
                            $wallet->wallet_balance = $wallet->wallet_balance + $code->points;
                            $wallet->accessible_balance -= 1;
                            $wallet->save();


                            //                            $outMessage = OutMessage::create([
//                                'message' =>
//                                'Thanks for participating in the Kansai Plascon Loyalty Program. You have been rewarded ' .
//                                    $code->points .
//                                    ' points. Your current points are ' .
//                                    $customer->points,
//                                'to' => $request->phone,
//                                'in_message_id' => $InMessage->id,
//                                'status' => 'Pending',
//                            ]);

                            return response()->json([
                                'status' => 'success',
                                'message' =>
                                    'You have been rewarded ' .
                                    $code->points .
                                    ' points.',
                                'data' =>
                                    'Thanks for participating in the Plascon Loyalty Program. You have been rewarded ' .
                                    $code->points .
                                    ' points. Your current points are ' .
                                    $customer->points,
                            ]);
                        }
                    } else {
                        //update in message status
                        $InMessage->status = 'inValid';
                        $InMessage->save();

                        //                        $outMessage = OutMessage::create([
//                            'message' =>
//                            'Thanks for participating in the Plascon Loyalty Program. This code is invalid. Please check the scratch card and try again or contact your Plascon agent',
//                            'to' => $request->phone,
//                            'in_message_id' => $InMessage->id,
//                            'status' => 'Pending',
//                        ]);
                        return response()->json([
                            'status' => 'error',
                            'message' => 'This code is invalid.',
                            'data' =>
                                'Thanks for participating in the Plascon Loyalty Program. This code is invalid. Please check the scratch card and try again or contact your Plascon agent',
                        ]);
                    }
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Customer does not exist',
                    'data' => null,
                ]);
            }
        }
    }


    public function customerVoucher(Request $request): JsonResponse
    {
        $phone = $request->get('phone');
        $limit = $request->get('limit');

        if (!$phone) {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number is required',
                'data' => null,
            ]);
        }

        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            //'limit' => '',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        $messages = InMessage::where('from', $phone)->orderByDesc('created_at')->paginate();


        $validVoucherCodes = $messages->where('status', 'valid')->pluck('message')->unique();
        $pointsMap = Code::whereIn('code', $validVoucherCodes)->pluck('points', 'code');

        $messages->transform(function ($message) use ($pointsMap) {
            $message->points = $pointsMap[$message->message] ?? 0;
            return $message;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Customer Vouchers',
            'data' => $messages,
            'total' => $messages->count(),
            'earnedPoints' => $messages->sum('points'),
        ]);
    }

    //Register customer feedback
    public function customerFeedback(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'message' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        } else {
            //Get customer details using phone number
            $customer = Customer::where('msisdn', $request->phone)->first();
            if ($customer) {
                //Register feedback
                $feedback = Feedback::create([
                    'name' => $customer->name,
                    'msisdn' => $request->phone,
                    'feedback' => $request->message,
                    'status' => 'new',
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Feedback submitted successfully',
                    'data' => $feedback,
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Customer does not exist',
                    'data' => null,
                ]);
            }
        }
    }


    public function customerWithdraw(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'amount' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }

        $customer = Customer::where('msisdn', $request->phone)->first();
        if ($customer) {
            $wallet = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($wallet) {
                if ($wallet->wallet_balance >= $request->amount) {
                    $wallet->wallet_balance -= $request->amount;
                    if ($wallet->save()) {
                        //Create transaction record
                        $transaction = Transaction::create([
                            "user_reference" => $customer->id,
                            "transaction_type" => "withdrawal",
                            "transaction_amount" => $request->amount,
                            "transaction_reference" => Str::uuid(),
                            "transaction_status" => "pending",
                            "transaction_description" => "Plascon withdrawal",
                            "initiator" => "app",
                            'transaction_params' => json_encode([
                                'channel' => 'app',
                                'channel_params' => $request->phone,
                                'amount' => $request->amount,
                                'currency' => 'UGX'
                            ])

                        ]);
                        //Create payment record
                        $payment = Payment::create([
                            "phone" => $wallet->wallet_identifier,
                            "amount" => $request->amount,
                            "status" => "pending",
                            "transaction_id" => $transaction->transaction_reference,
                            "description" => "Plascon painters",
                        ]);

                        if ($payment) {
                            $transaction->update(['transaction_status' => 'success']);
                        }


                    }
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Withdrawal successful',
                        'data' => $wallet,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Insufficient balance',
                        'data' => null,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Wallet does not exist',
                    'data' => null,
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer does not exist',
                'data' => null,
            ]);
        }
    }

    public function getCustomerWithdraw(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required',
            'limit' => 'nullable|integer',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'data' => $validator->errors(),
            ]);
        }
        //Check if user is registered
        $customer = Customer::where('msisdn', $request->phone)->first();

        if ($customer) {
            $query = Transaction::where('user_reference', $customer->id)->orderBy('created_at', 'desc')->where('transaction_type', 'withdrawal');
            $withdrawals = $request->limit ? $query->limit($request->limit)->get() : $query->paginate(10);

        }
        $lifetime_withdrawal = $customer ? Transaction::where('user_reference', $customer->id)->where('transaction_type', 'withdrawal')->sum('transaction_amount') : 0;

        return response()->json([
            'status' => 'success',
            'message' => 'Customer transactions',
            'lifetime_withdrawal' => $lifetime_withdrawal,
            'data' => $withdrawals

        ]);
    }


}
