<?php

namespace App\Http\Controllers\APP;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Dealer;
use App\Models\OneTimeAuth;
use App\Models\OutMessage;
use App\Models\Staff;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AppAuthController extends Controller
{

    //Validate customer
    public function validateCustomer(Request $request): JsonResponse
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
            ]);
        } else {
            //Get customer details using phone number from Wallet
            $customer = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($customer) {
                if($customer->wallet_category == 'customer'){
                    $data = Customer::where('msisdn', $request->phone)->first();
                    if(!$data){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Customer does not exist',
                            'data' => null,
                        ]);
                    }
                    if($data->status != 'approved'){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Customer is inactive, please contact the admin',
                            'data' => null,
                        ]);
                    }

                    $customer['name'] = $data['name'];
                    $customer['category'] = 'customer';
                    $customer['location'] = $data['location'];
                    $customer['district'] = $data['district'];
                    $customer['dealer_status'] = $data['status'];

                }elseif ($customer->wallet_category == 'dealer'){
                    $data = Dealer::where('dealer_phone', $request->phone)->first();
                    if (!$data){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Customer does not exist',
                            'data' => null,
                        ]);
                    }
                    if($data->status != 'approved'){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Dealer is inactive, please contact the admin',
                            'data' => null,
                        ]);
                    }
                    $customer['name'] = $data['dealer_name'];
                    $customer['category'] = 'dealer';
                    $customer['location'] = $data['dealer_location'];
                    $customer['district'] = $data['dealer_district'];
                    $customer['customer_status'] = $data['status'];
                }
                elseif ($customer->wallet_category == 'staff'){
                    $data = Staff::where('phone_number', $request->phone)->first();
                    if (!$data){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Customer does not exist',
                            'data' => null,
                        ]);
                    }
                    if($data->status != 'active'){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Staff is inactive, please contact the admin',
                            'data' => null,
                        ]);
                    }
                    $customer['name'] = $data['staff_name'];
                    $customer['category'] = 'staff';
                    $customer['location'] = $data['staff_location'];
                    $customer['district'] = $data['staff_district'];
                    $customer['staff_status'] = $data['status'];
                }
                return response()->json([
                    'status' => 'success',
                    'message' => 'Customer found',
                    'data' => $customer,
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

    //Request user OTP
    public function requestUserOTP(Request $request): JsonResponse
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
            ]);
        } else {
            $customer = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($customer) {
                //Check if user has an active OTP
                $otp_exists = OneTimeAuth::where('phone', $customer->wallet_identifier)
                    ->where('status', 'used')
                    ->where('auth_token_status', 'active')
                    ->where('auth_token_expiry', '>', Carbon::now())
                    ->first();
                if ($otp_exists) {
                    //Expire the OTP
                    $otp_exists->auth_token_status = 'expired';
                    $otp_exists->save();
                }

                $otp = rand(1000, 9999);

                //Save OTP in One Time Password table
                $reg = OneTimeAuth::create([
                    'phone' => $customer->wallet_identifier,
                    'otp' => $otp,
                    'status' => 'pending',
                    'auth_token' => md5($otp . $customer->wallet_identifier),
                    'auth_token_expiry' => Carbon::now()->addDays(7),
                    'auth_token_status' => 'pending',
                ]);

                if ($reg) {
                    //SEND OTP SMS TO CUSTOMER
                    OutMessage::create([
                        'to' => $request->phone,
                        'message' =>
                            'Your Plascon Painters Program OTP is ' .
                            $otp,
                        'status' => 'pending',
                        'in_message_id' => time(),
                    ]);

                    return response()->json([
                        'status' => 'success',
                        'message' => 'OTP sent successfully',
                        'data' => $otp,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'OTP not sent',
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
    }

    //Validate OTP
    public function validateUserOTP(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'otp' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
            ]);
        } else {

            $customer = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($customer) {
                $otp = OneTimeAuth::where('phone', $request->phone)
                    ->where('otp', $request->otp)
                    ->where('status', 'pending')
                    ->first();

                if ($otp) {
                    $userData = $this->getUserDetails($customer->wallet_identifier, $customer->wallet_category);
                    //Activate OTP
                    $otp->status = 'used';
                    $otp->auth_token_status = 'active';
                    $otp->save();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'OTP validated successfully',
                        'token' => $otp->auth_token,
                        'expiry' => $otp->auth_token_expiry,
                        'data' => $userData,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'OTP not found',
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
    }

    //Login user
    public function loginUser(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'phone' => 'required',
            'pin' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
            ]);
        } else {
            $customer = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($customer) {
                $userData = $this->getUserDetails($customer->wallet_identifier, $customer->wallet_category);
                if ($userData) {
                    if ($userData->status == 'approved') {
                        if ($userData->pin == $request->pin) {
                            return response()->json([
                                'status' => 'success',
                                'message' => 'Login successful',
                                'data' => $userData,
                            ]);
                        } else {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Invalid PIN',
                                'data' => null,
                            ]);
                        }
                    } else {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'User is inactive, please contact the admin',
                            'data' => null,
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User does not exist',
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



    }

    private function getUserDetails($phone, $wallet_category)
    {
        if($wallet_category == 'dealer') {
            $customer = Dealer::where('dealer_phone', $phone)->first();
            $customer->makeHidden(['registered_by', 'updated_at','created_at','parent_dealer']);
        } else {
            $customer = Customer::where('msisdn', $phone)->first();
            $customer->makeHidden(['otp', 'updated_at','approved_by','created_at']);
        }
        return $customer;
    }

    public function resetCustomerPIN($phone): JsonResponse
    {
        $customer = Wallet::where('wallet_identifier', $phone)->first();
        if ($customer) {
            $otp = rand(1111, 9999);

            $reg = OneTimeAuth::create([
                'phone' => $customer->wallet_identifier,
                'otp' => $otp,
                'status' => 'new',
                'auth_token' => md5($otp . $customer->wallet_identifier),
                'auth_token_expiry' => Carbon::now()->addDays(3),
                'auth_token_status' => 'pending',
            ]);

            //SEND OTP SMS TO CUSTOMER
            OutMessage::create([
                'to' => $phone,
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
}
