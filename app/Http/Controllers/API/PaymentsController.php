<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentsController extends BaseController
{
    public function getPayments()
    {
        $messages = Payment::orderBy('id', 'desc')->paginate(25);
        return $this->sendResponse($messages, 'Payments retrieved successfully.');
    }
}
