<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\Request;
use App\Models\InMessage;
use App\Models\OutMessage;
use App\Models\Customer;

class MessagesController extends BaseController
{


    public function getInMessages()
    {
        $messages = InMessage::orderBy('id', 'desc')->paginate(25);
        return $this->sendResponse($messages, 'InMessages retrieved successfully.');
    }

    public function getOutMessages()
    {
        $messages = OutMessage::orderBy('id', 'desc')->paginate(25);
        return $this->sendResponse($messages, 'OutMessages retrieved successfully.');
    }

    public function getUserInMessage($id)
    {
        $customer = Customer::find($id);
        //Get count of all messages received from customer's number
        $summary = [];
        $summary['total'] = InMessage::where('from', $customer->msisdn)->count();
        $summary['valid'] = InMessage::where('from', $customer->msisdn)->where('status', 'valid')->count();
        $summary['messages'] = InMessage::where('from', $customer->msisdn)->orderBy('id', 'desc')->paginate(25);
        return $this->sendResponse($summary, 'User InMessages retrieved successfully.');
    }
}
