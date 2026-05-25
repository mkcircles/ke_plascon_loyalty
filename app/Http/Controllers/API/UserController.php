<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Dealer;
use App\Models\OutMessage;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserController extends BaseController
{
    use HelperTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::paginate();
        return $this->sendResponse($users, 'Users retrieved successfully.');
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
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        //Encrypt password
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        //Send Email to user
//        $message = "Your Plascon Painters Program account has been created. You can now login to your account with the details below.<br> Email: ".$user->email."<br> Password: ".$input['password'];
//        Mail::send([], [], function ($message) use ($user, $message) {
//            $message->to($user->email)
//                ->subject('Plascon Painters Program Account Created')
//                ->setBody($message, 'text/html');
//        });
        return $this->sendResponse($user->toArray(), 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        //Delete user
        $user = User::find($id);
        $user->delete();
        return $this->sendResponse($user->toArray(), 'User deleted successfully.');
    }


    //REGISTER DEALER
    public function registerDealer(Request $request){
        $input = $request->all();
        $validator = Validator::make($input, [
            'dealer_name' => 'required',
            'dealer_location' => 'required',
            'dealer_district' => 'required',
            'dealer_phone' => 'required|unique:dealers',
           // 'dealer_email' => 'required',
            //'registered_by' => 'required',
            'category' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        //Create dealer
        $input['registered_by'] = auth()->user()->id;
        $input['dealer_phone'] = $this->formatPhoneNumber($input['dealer_phone']);

        $dealer = Dealer::create($input);
        //Create dealer wallet
        $wallet = Wallet::create([
            'user_reference' => $dealer->id,
            'wallet_category' => 'dealer',
            'wallet_identifier' => $dealer->dealer_phone,
            'wallet_balance' => 0,
            'accessible_balance' => 0,
        ]);
        //Send SMS to dealer
        $message = "Your Plascon Painters Program dealer account has been created. Download our app on ".env('SHORT_URL')." or dial ".env('USSD_CODE')." to access your account.";
        //Create OutMesssage
        $outMessage = OutMessage::create([
            'message' => $message,
            'to' => $dealer->dealer_phone,
            'in_message_id' => time(),
            'status' => 'Pending'
        ]);


        return $this->sendResponse($dealer->toArray(), 'Dealer created successfully.');
    }

    //Get all dealers
    public function getDealers(Request $request){

        if($request->has('search')){
            $dealers = Dealer::with('wallet')
                ->where('dealer_name', 'like', '%'.$request->search.'%')
                ->where('dealer_code', 'like', '%'.$request->search.'%')
                ->orWhere('dealer_location', 'like', '%'.$request->search.'%')
                ->orWhere('dealer_district', 'like', '%'.$request->search.'%')
                ->orderBy('id', 'desc')
                ->paginate(20);
            return $this->sendResponse($dealers, 'Customers search retrieved successfully.');
        }

        $dealers = Dealer::where('category','dealer')->with('wallet')->orderBy('id', 'desc')->paginate(20);
        return $this->sendResponse($dealers, 'Customers retrieved successfully.');
    }

    //Get dealer
    public function getDealer($id){
        $dealer = Dealer::with('wallet','staffs')->find($id);
        if (is_null($dealer)) {
            return $this->sendError('Dealer not found.');
        }
        return $this->sendResponse($dealer->toArray(), 'Dealer retrieved successfully.');
    }

    //Get Dealer Transactions
    public function getDealerTransactions($id){
        $dealer = Dealer::find($id);
        if (is_null($dealer)) {
            return $this->sendError('Dealer not found.');
        }
        $transactions = Transaction::whereIn('initiator',[$dealer->dealer_phone,$id])
            ->WhereIn('transaction_type',['Units Transfer','wallet_transfer'])
            ->orderBy('id', 'desc')->get();
        return $this->sendResponse($transactions->toArray(), 'Dealer transactions retrieved successfully.');
    }

    //Delete dealer
    public function deleteDealer($id){
        $dealer = Dealer::find($id);
        if (is_null($dealer)) {
            return $this->sendError('Dealer not found.');
        }
        $dealer->delete();
        //Delete dealer wallet
        $wallet = Wallet::where('user_reference', $id)->where('wallet_category', 'dealer')->first();
        $wallet->delete();

        return $this->sendResponse($dealer->toArray(), 'Dealer deleted successfully.');
    }

    //Update dealer status
    public function updateDealerStatus($id, $status){
        $dealer = Dealer::find($id);
        if (is_null($dealer)) {
            return $this->sendError('Dealer not found.');
        }
        $dealer->status = $status;
        $dealer->save();
        return $this->sendResponse($dealer->toArray(), 'Dealer status updated successfully.');
    }

    //Get Dealers list for dropdown
    public function getDealersList(){
        $dealers = Dealer::select('id', 'dealer_name','dealer_code')->get();
        return $this->sendResponse($dealers, 'Dealers retrieved successfully.');
    }



}
