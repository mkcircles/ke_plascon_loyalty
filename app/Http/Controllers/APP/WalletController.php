<?php

namespace App\Http\Controllers\APP;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Dealer;
use App\Models\OneTimeAuth;
use App\Models\OutMessage;
use App\Models\Staff;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    use HelperTrait;
    public function getWalletBalance(Request $request)
    {
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        //Check if the token is valid
        if ($validated->status == 'success') {
            //Get the wallet balance
            $wallet = Wallet::where('wallet_identifier',$validated->data->phone)->first();
            //Return success
            return response()->json([
                'status' => 'success',
                'message' => 'Wallet balance retrieved',
                'data' => $wallet,
            ]);
        } else {
            //Return error
            return $validated;
        }
    }

    public function getProfile(Request $request)
    {
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        //Check if the token is valid
        if ($validated->status == 'success') {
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

            //Check in Wallet table if the user_reference exists
            $wallet = Wallet::where('wallet_identifier', $request->phone)->first();
            if ($wallet) {
                if ($wallet->wallet_category == 'customer') {
                    $customer = Customer::with('wallet')->where('msisdn', $request->phone)->first();
                    if (!$customer) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Customer does not exist',
                            'data' => null,
                        ]);
                    }else{
                        $customer['category'] = 'customer';
                        return response()->json([
                            'status' => 'success',
                            'message' => 'Customer profile',
                            'data' => $customer,
                        ]);
                    }
                }
                elseif($wallet->wallet_category == 'dealer') {
                    $dealer = Dealer::with('wallet')->where('dealer_phone', $request->phone)->first();
                    if(!$dealer){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Dealer does not exist',
                            'data' => null,
                        ]);
                    }else{
                        $dealer['category'] = 'dealer';
                        $dealer['staff'] = Staff::where('dealer_id', $dealer->id)->count();
                        return response()->json([
                            'status' => 'success',
                            'message' => 'Dealer profile',
                            'data' => $dealer,
                        ]);
                    }
                }
                elseif($wallet->wallet_category == 'staff') {
                    $staff = Staff::where('phone_number', $request->phone)->first();
                    if(!$staff){
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Staff does not exist',
                            'data' => null,
                        ]);
                    }else{
                        $dealer = Dealer::where('id', $staff->dealer_id)->first();
                        $staff['wallet'] = $dealer->wallet;
                        $staff['category'] = 'staff';
                        return response()->json([
                            'status' => 'success',
                            'message' => 'Staff profile',
                            'data' => $staff,
                        ]);
                    }
                }
                else{
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User category not found',
                        'data' => null,
                    ]);
                }
            }
            else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Customer does not exist',
                    'data' => null,
                ]);
            }
        } else {
            //Return error
            return $validated;
        }

    }

    //Create sub dealers
    public function createSubDealer(Request $request)
    {
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        //Check if the token is valid
        if ($validated->status == 'success') {
            $input = $request->all();
            $validator = Validator::make($input, [
                'dealer_name' => 'required',
                'dealer_phone' => 'required',
                'dealer_location' => 'required',
                'dealer_district' => 'required',
                'parent_dealer' => 'required|exists:dealers,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation error',
                    'data' => $validator->errors(),
                ]);
            }

            //Check if the dealer exists
            $dealer = Dealer::where('dealer_phone', $request->dealer_phone)->first();
            if ($dealer) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Phone Number is already registered',
                    'data' => null,
                ]);
            }

            //Create the dealer
            $dealer = Dealer::create([
                'dealer_name' => $request->dealer_name,
                'dealer_code' => null,
                'dealer_location' => $request->dealer_location,
                'dealer_district' => $request->dealer_district,
                'dealer_phone' => $request->dealer_phone,
                'dealer_email' => null,
                'status' => 'pending',
                'registered_by' => $request->parent_dealer,
                'category' => 'sub-dealer',
                'parent_dealer' => $request->parent_dealer,
            ]);

            //Create Wallet for dealer
            $wallet = Wallet::create([
                'wallet_identifier' => $request->dealer_phone,
                'wallet_category' => 'dealer',
                'wallet_balance' => 0,
                'user_reference' => $dealer->id,
            ]);

            //Send SMS to dealer
            $message = "Your Plascon Painters Program dealer account has been created. Download our app on " . env('APP_URL') . " or dial " . env('USSD_CODE') . " to access your account.";
            //Create OutMesssage
            OutMessage::create([
                'message' => $message,
                'to' => $dealer->dealer_phone,
                'in_message_id' => time(),
                'status' => 'Pending'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Sub dealer created',
                'data' => $dealer,
            ]);
        } else {
            //Return error
            return $validated;
        }
    }

    //Create staff
    public function createStaff(Request $request)
    {
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());


        //Check if the token is valid
        if ($validated->status == 'success') {
            $input = $request->all();
            $validator = Validator::make($input, [
                'staff_name' => 'required',
                'phone_number' => 'required',
                'dealer_id' => 'required|exists:dealers,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation error',
                    'data' => $validator->errors(),
                ]);
            }
            $phone = $this->formatPhoneNumber($request->phone_number);
            //Check if the staff exists
            $staff = Wallet::where('wallet_identifier', $phone)->first();
            if ($staff) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Phone Number is already registered',
                    'data' => null,
                ]);
            }

            //Create the staff
            $staff = Staff::create([
                'staff_name' => $request->staff_name,
                'phone_number' => $phone,
                'status' => 'active',
                'dealer_id' => $request->dealer_id,
                'created_by' => 1,
            ]);

            //Create a wallet for the staff
            $wallet = [
                'user_reference' => $staff->id,
                'wallet_identifier' => $staff->phone_number, //This should be unique
                'wallet_category' => 'staff',
                'balance' => 0,
                'status' => 'active',
                'created_by' => 1,
            ];
            Wallet::create($wallet);

            //Send SMS to staff
            $message = "Your Plascon Painters Program staff account has been created. Download our app on " . env('APP_URL') . " or dial " . env('USSD_CODE') . " to access your account.";
            //Create OutMesssage
            OutMessage::create([
                'message' => $message,
                'to' => $staff->dealer_phone,
                'in_message_id' => time(),
                'status' => 'Pending'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Staff created',
                'data' => $staff,
            ]);
        } else {
            //Return error
            return $validated;
        }
    }

    //Manage staff status
    public function manageStaffStatus($id)
    {
        $staff = Staff::find($id);
        if (!$staff) {
            return response()->json([
                'status' => 'error',
                'message' => 'Staff not found',
                'data' => null,
            ]);
        }

        $status = $staff->status == 'active' ? 'inactive' : 'active';
        $staff->status = $status;
        $staff->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Staff status updated',
            'data' => $staff,
        ]);
    }


    public function getDealerStaff(Request $request)
    {
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        //Check if the token is valid
        if ($validated->status == 'success') {
            $dealer_phone = $validated->data->phone;
            $dealer = Dealer::where('dealer_phone', $dealer_phone)->first();
            $staff = Staff::where('dealer_id', $dealer->id)->get();
            return response()->json([
                'status' => 'success',
                'message' => 'Staff retrieved',
                'data' => $staff,
            ]);
        } else {
            //Return error
            return $validated;
        }
    }



}
