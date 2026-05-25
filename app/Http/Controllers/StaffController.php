<?php

namespace App\Http\Controllers;

use App\Http\Controllers\API\BaseController;
use App\Models\Staff;
use App\Models\Wallet;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StaffController extends BaseController
{
    use HelperTrait;
    public function registerStaff(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'staff_name' => 'required',
            'phone_number' => 'required',
            'dealer_id' => 'required|exists:dealers,id'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $input['phone_number'] = $this->formatPhoneNumber($input['phone_number']);
        $input['created_by'] = auth()->user()->id;

        $staff = Staff::create($input);

        //Create a wallet for the staff
        $wallet = [
            'user_reference' => $staff->id,
            'wallet_identifier' => $staff->phone_number, //This should be unique
            'wallet_category' => 'staff',
            'balance' => 0,
            'status' => 'active',
            'created_by' => auth()->user()->id,
        ];
        Wallet::create($wallet);

        return $this->sendResponse($staff->toArray(), 'Staff created successfully.');
    }

    public function deleteStaff($id)
    {
        $staff = Staff::find($id);
        $staff->delete();
        return $this->sendResponse($staff->toArray(), 'Staff deleted successfully.');
    }

    public function updateStaffStatus(Request $request, $id)
    {
        $staff = Staff::find($id);

        $staff->status = $staff->status== 'active' ? 'inactive' : 'active';
        $staff->save();

        return $this->sendResponse($staff->toArray(), 'Staff status updated successfully.');
    }
}
