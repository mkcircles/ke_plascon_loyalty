<?php

namespace App\Http\Controllers\APP;

use App\Http\Controllers\API\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\OneTimeAuth;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AppTransactionController extends BaseController
{
    use HelperTrait;

    public function fetchProducts(Request $request){
        //Validate the token in the headers
        $validated = json_decode($this->validateToken($request->headers->all()));

        //Check if the token is valid
        if ($validated->status == 'success') {
            $products = Product::all();
            return $this->sendResponse($products, 'Products retrieved successfully.');
        } else {
            return $validated;
        }
    }

    private function calculateTransactionAmount(mixed $transaction_params): float|int
    {
        $transaction_params = json_decode($transaction_params);
        $transaction_amount = 0;
        foreach ($transaction_params->products as $param) {
            $product = Product::where('product_code', $param->product_code)->first();
            $transaction_amount += $product->product_price * $param->product_quantity;
        }
        return $transaction_amount;
    }

    public function getTransactions(Request $request){
        //Validate the token in the headers
        $validated = json_decode($this->validateToken($request->headers->all()));

        //Check if the token is valid
        if ($validated->status == 'success') {
            //Get the wallet balance
            $wallet = Wallet::where('wallet_identifier',$validated->data->phone)->first();
            //Return success
            return $this->sendResponse($wallet, 'Wallet balance retrieved successfully.');
        } else {
            //Return error
            return $validated;
        }

    }

    public function getTransactionsByUser(Request $request){
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());
        //Get last parameter on the URL
        $user_reference = $request->segment(4);

        //Check if the token is valid
        if ($validated->status == 'success') {
            $input = $request->all();

            //Get User transactions
            $transactions = Transaction::where('user_reference', $user_reference)
                ->orWhere('initiator',$user_reference)->orderBy('id','desc')->paginate();
            //Return success
            return $this->sendResponse($transactions, 'Transactions retrieved successfully.');
        } else {
            //Return error
            return $validated;
        }

    }

    public function getTransactionsByInitiator($id){
        $transactions = Transaction::where('initiator', $id)->paginate();
        return $this->sendResponse($transactions, 'Transactions retrieved successfully.');
    }

    public function createTransaction(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'user_reference' => 'required|exists:wallets,wallet_identifier',
            'initiator' => 'required|exists:wallets,wallet_identifier',
            'transaction_type' => 'required',
            'transaction_description' => 'required',
            'transaction_params' => 'required',
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input['transaction_reference'] = Str::uuid();
        $input['transaction_status'] = 'pending';
        $input['transaction_amount'] = $this->calculateTransactionAmount($input['transaction_params']);

        $transaction = Transaction::create($input);
        return $this->sendResponse($transaction->toArray(), 'Transaction created successfully.');
    }

    //Create a new transaction to transfer wallet balance to another wallet
    public function createWalletTransfer(Request $request){
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        if ($validated->status == 'success') {
            $input = $request->all();
            $validator = Validator::make($input, [
                'user_reference' => 'required',
                'initiator' => 'required|exists:wallets,wallet_identifier',
                //'transaction_type' => 'required',
                //'transaction_description' => 'required',
                'transaction_amount' => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Error.', $validator->errors());
            }
            //Check if the user wallet exists


            $input['transaction_type'] = 'Units Transfer';
            $input['transaction_reference'] = Str::uuid();
            $input['transaction_status'] = 'pending';
            $input['transaction_description'] = 'Wallet transfer of ' . $input['transaction_amount'] . Str::plural('unit',$input['transaction_amount']).' to ' . $input['user_reference'] . ' from ' . $input['initiator'];

            $transaction = Transaction::create($input);

            $wallet = Wallet::where('wallet_identifier', $input['initiator'])->first();

            if($wallet->wallet_category == 'staff'){
                $dealer = Dealer::where('id', $wallet->dealer_id)->first();
                $wallet = $dealer->wallet;
            }
            if ($wallet->accessible_balance < $input['transaction_amount']) {
                //Fail the transaction and return error
                $transaction->transaction_status = 'failed';
                $transaction->reason = 'Insufficient balance.';
                $transaction->save();

                return $this->sendError('Insufficient balance to process this transaction.', 'Insufficient balance to process this transaction.');
            }else{
                //Credit the amount to the user's wallet
                $beneficiary = Wallet::where('wallet_identifier',$input['user_reference'])->first();
                if(!$beneficiary){
                    return $this->sendError('Beneficiary phone number is not registered on the Plascon painters program.', 'Beneficiary phone number is not registered on the Plascon painters program.');
                }

                //Deduct the amount from the initiator's wallet
                if($wallet->wallet_category == 'dealer')
                    $wallet->accessible_balance -= $input['transaction_amount'];
                else
                    $wallet->wallet_balance -= $input['transaction_amount'];

                $wallet->save();


                if($beneficiary->wallet_category == 'customer'){
                    $beneficiary->accessible_balance += $input['transaction_amount'];
                }
                else{
                    $beneficiary->accessible_balance += $input['transaction_amount'];
                }

                $beneficiary->save();

                //Update the transaction status
                $transaction->transaction_status = 'success';
                $transaction->save();

                return $this->sendResponse($transaction->toArray(), 'Transaction created successfully.');
            }
        } else {
            return $validated;
        }
    }

    //Create a new transaction to withdraw wallet to Mobile Money
    public function createWalletWithdraw(Request $request){
        $token = $this->validateToken($request->headers->all());
        //Validate the token in the headers
        $validated = json_decode($token->content());

        if ($validated->status == 'success') {
            $input = $request->all();
            $validator = Validator::make($input, [
                'user_reference' => 'required|exists:wallets,wallet_identifier',
                'initiator' => 'required|exists:wallets,wallet_identifier',
                //'transaction_type' => 'required',
                //'transaction_description' => 'required',
                'transaction_amount' => 'required',
            ]);

            if($validator->fails()){
                return $this->sendError('Validation Error.', $validator->errors());
            }
            $input['transaction_type'] = 'wallet_withdraw';
            $input['transaction_reference'] = Str::uuid();
            $input['transaction_status'] = 'pending';
            $input['transaction_description'] = 'Wallet withdrawal of '.$input['transaction_amount'].' to '.$input['initiator'];

            $transaction = Transaction::create($input);

            //Check if initiator has enough balance
            $wallet = Wallet::where('wallet_identifier',$input['initiator'])->first();
            if ($wallet->wallet_balance < $input['transaction_amount']) {
                //Fail the transaction and return error
                $transaction->transaction_status = 'failed';
                $transaction->reason = 'Insufficient balance.';
                $transaction->save();

                return $this->sendError('Insufficient balance.', 'Insufficient balance.');
            }else{
                //Deduct the amount from the initiator's wallet
                $wallet->wallet_balance -= $input['transaction_amount'];
                $wallet->save();

               //Write transaction in Payments table
                $payment = Payment::create([
                    "phone" => $wallet->wallet_identifier,
                    "amount" => $input['transaction_amount'],
                    "status" => "pending",
                    "transaction_id" => $transaction->transaction_reference,
                    "description" => "Plascon withdrawal",
                ]);
                //Update the transaction status
                $transaction->transaction_status = 'success';
                $transaction->save();
            }
        } else {
            return $validated;
        }
    }

}

