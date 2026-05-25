<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\OutMessage;

class CustomerController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->has('search')) {
            $customers = Customer::with('wallet')->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('msisdn', 'like', '%' . $request->search . '%')
                ->orderBy('id', 'desc')
                ->paginate(20);
            return $this->sendResponse($customers, 'Customers search retrieved successfully.');
        }
        $customers = Customer::with('wallet')->orderBy('id', 'desc')->paginate(20);
        return $this->sendResponse($customers, 'Customers retrieved successfully.');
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $customer = Customer::with('wallet')->find($id);
        return $this->sendResponse($customer, 'Customer retrieved successfully.');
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
        $user = Customer::find($id);
        $user->delete();
        return $this->sendResponse($user, 'Customer deleted successfully.');
    }

    public function changeCustomerStatus($id, $status)
    {
        $customer = Customer::find($id);
        $customer->status = $status;
        $customer->save();
        //Make Wallet for customer active
        $wallet = Wallet::where('user_reference', $customer->id)
            ->where('wallet_category', 'customer')
            ->first();
        $wallet->status = $status == 'approved' ? 'active' : 'suspended';
        $wallet->save();

        //send sms to customer to notify them of their status
        if ($status == 'approved') {
            $message = 'Your Plascon Painters Program account has been approved. You can now submit your vouchers by dialing ' . env('USSD_CODE');
        } else {
            $message = 'Your account on the Plascon Painters Program account has been rejected. Please contact the admin for more information.';
        }

        $outMessage = OutMessage::create([
            'message' => $message,
            'to' => $customer->msisdn,
            'in_message_id' => time(),
            'status' => 'Pending'
        ]);

        return $this->sendResponse($customer, 'Customer status changed successfully.');
    }
}
