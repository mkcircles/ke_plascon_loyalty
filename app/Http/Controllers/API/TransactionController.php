<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\API\BaseController;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransactionController extends BaseController
{
    //Get all transactions paginated
    public function getTransactions()
    {
        $transactions = Transaction::paginate();
        return $this->sendResponse($transactions, 'Transactions retrieved successfully.');
    }

    //Get transactions by user
    public function getTransactionsByUser($id)
    {
        $transactions = Transaction::where('user_reference', $id)->orWhere('initiator',$id)
            ->orderBy('id','asc')->paginate();
        return $this->sendResponse($transactions, 'Transactions retrieved successfully.');
    }

    //Get transactions by initiator
    public function getTransactionsByInitiator($id)
    {
        $transactions = Transaction::where('initiator', $id)->orderBy('id','desc')->paginate();
        return $this->sendResponse($transactions, 'Transactions retrieved successfully.');
    }

    //Create a new transaction
    public function createTransaction(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'user_reference' => 'required',
            'initiator' => 'required',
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

    private function calculateTransactionAmount(mixed $transaction_params)
    {
        $transaction_params = json_decode($transaction_params);
        $transaction_amount = 0;
        foreach ($transaction_params->products as $param) {
            //Get points for each product
            $product = Product::find($param->product_id);
            $transaction_amount += $product->points * $param->quantity;
        }
        return $transaction_amount;
    }
}
