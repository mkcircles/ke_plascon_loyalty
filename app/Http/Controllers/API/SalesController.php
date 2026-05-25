<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\OutMessage;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SalesController extends BaseController
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->has('search')){
            $sales = Sale::with('dealer')->where('invoice_number', 'like', '%'.$request->search.'%')
                ->orWhere('transaction_date', 'like', '%'.$request->search.'%')
                ->orderBy('id', 'desc')
                ->paginate(20);
            return $this->sendResponse($sales, 'Customers search retrieved successfully.');
        }
        $sales = Sale::orderBy('id', 'desc')->paginate();

        return $this->sendResponse($sales, 'Sales retrieved successfully.');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'dealer_id' => 'required|exists:dealers,id',
            'invoice_number' => 'required',
            //'transaction_amount' => 'required',
            'points_awarded' => 'required',
            //'transaction_date' => 'required',
            //'awarded_by' => 'required',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $input['transaction_amount'] = 0;
        $input['awarded_by'] = auth()->user()->id;
        $input['transaction_date'] = date('Y-m-d H:i:s');
        DB::transaction(function () use ($input) {
            $sale = Sale::create($input);
            //If the sale is created successfully, we need to update the wallet of the dealer
            if($sale){
                $dealer = Dealer::find($sale->dealer_id);
                $wallet = Wallet::where('wallet_identifier', $dealer->dealer_phone)->first();
                $wallet->accessible_balance = $wallet->accessible_balance + $sale->points_awarded;
                $wallet->save();
                //Create a transaction
                $transaction = [
                    'transaction_reference' => time(),
                    'user_reference' => $dealer->dealer_phone,
                    'initiator' => auth()->user()->id,
                    'transaction_type' => 'WalletCredit',
                    'transaction_amount' => $sale->points_awarded,
                    'transaction_description' => 'Units awarded for invoice number '.$sale->invoice_number,
                    'transaction_params' => json_encode(['invoice_number' => $sale->invoice_number,"initiator"=>NULL,"receiver"=>$dealer->dealer_phone]),
                    'transaction_status' => 'Completed'
                ];
                $transaction = Transaction::create($transaction);


                //Send a message to the dealer
//                $message = "You have been awarded ".$sale->points_awarded." points for invoice number ".$sale->invoice_number." on ".$sale->transaction_date;
//                //Create OutMesssage
//                $outMessage = OutMessage::create([
//                    'message' => $message,
//                    'to' => $dealer->dealer_phone,
//                    'in_message_id' => time(),
//                    'status' => 'Pending'
//                ]);
                return $this->sendResponse($sale->toArray(), 'Sale created successfully.');
            }
            else{
                return $this->sendError('Sale not created.');
            }
        });


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $sale = Sale::where('id',$id)->paginate();
        if (is_null($sale)) {
            return $this->sendError('Sale not found.');
        }
        return $this->sendResponse($sale->toArray(), 'Sale retrieved successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function uploadSalesFile(Request $request)
    {
        $error = [];
        //Upload file and save in the public folder
        $file = $request->file('file');
        $file_name = $file->getClientOriginalName();
        $file->move(public_path('sales'), $file_name);
        //Read the file and save the data in the database
        $file_path = public_path('sales/'.$file_name);
        $file_data = fopen($file_path, 'r');
        $file_columns = fgetcsv($file_data);
        $file_rows = [];
        while($row = fgetcsv($file_data)){
            $file_rows[] = array_combine($file_columns, $row);
            $dealer = Dealer::where('dealer_phone', $row[0])->first();
            if(!$dealer){
                $error[] = $row[0].' is not a registered dealer';
                continue;
            }

            $sale = new Sale();
            $sale->dealer_id = $dealer->id;
            $sale->invoice_number = $row[1];
            $sale->transaction_amount = $row[2];
            $sale->points_awarded = $row[3];
            $sale->transaction_date = $row[4];
            $sale->awarded_by = auth()->user()->id;
            $sale->save();

            //If the sale is created successfully, we need to update the wallet of the dealer
            if($sale){
                $dealer = Dealer::find($sale->dealer_id);
                $wallet = Wallet::where('wallet_identifier', $dealer->dealer_phone)->first();
                $wallet->balance = $wallet->balance + $sale->points_awarded;
                $wallet->save();
            }
        }
        fclose($file_data);
        //dd($file_rows);

        if(count($error) > 0){
            return $this->sendError('Sales uploaded with errors.', $error);
        }
        return $this->sendResponse($file_rows, 'Sales uploaded successfully.', $error);

    }

    public function getDealerSales($id)
    {
        $sales = Sale::where('dealer_id', $id)->paginate();
        return $this->sendResponse($sales->toArray(), 'Sales retrieved successfully.');
    }
}
