<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\Request;
use App\Models\Code;
use Validator;
use Illuminate\Support\Str;
use App\Models\Product;

class CodeController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $codes = Code::with('customer')->paginate(15);
        return $this->sendResponse($codes, 'Codes retrieved successfully.');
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
            'code' => 'required',
            'product_id' => 'required',
            'points' => 'required',
            'status' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $code = Code::create($input);
        return $this->sendResponse($code->toArray(), 'Code created successfully.');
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'code' => 'required',
            'product_id' => 'required',
            'points' => 'required',
            'status' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $code = Code::find($id);
        $code->code = $input['code'];
        $code->product_id = $input['product_id'];
        $code->points = $input['points'];
        $code->status = $input['status'];
        $code->save();
        return $this->sendResponse($code->toArray(), 'Code updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $code = Code::find($id);
        $code->delete();
        return $this->sendResponse($code->toArray(), 'Code deleted successfully.');
    }

    public function generateCodes(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'product_id' => 'required',
            'quantity' => 'required',
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $product = Product::find($input['product_id']);
        $codes = [];
        for ($i=0; $i < $input['quantity']; $i++) {
            $code = new Code();
            $code->code = $this->generateCode($product->code, 6);
            $code->product_id = $product->id;
            $code->points = $product->points;
            $code->status = 0;
            $code->save();
            array_push($codes, $code);
        }

        return $this->sendResponse($codes, 'Codes generated successfully.');
    }

    private function generateCode($seed, $length)
    {
        $code = '';
        $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charactersLength - 1)];
        }
        $final = $seed.$code;
        //Check if code already exists
        $exists = Code::where('code', $final)->first();
        if($exists){
            $this->generateCode($seed, $length);
        }
        return $seed.$code;
    }


    public function getProductCodesCount($product_id)
    {
        //Get code count by product and by status
        $codes = Code::where('product_id', $product_id)->get();
        $codes_count = $codes->count();
        $codes_used = $codes->where('status', 1)->count();
        $codes_unused = $codes->where('status', 0)->count();

        $data = [
            'codes_count' => $codes_count,
            'codes_used' => $codes_used,
            'codes_unused' => $codes_unused
        ];

        return $this->sendResponse($data, 'Codes count retrieved successfully.');
    }

    public function CodesCount()
    {
        //Count codes by status
        $codes = Code::all();
        $codes_count = $codes->count();
        $codes_used = $codes->where('status', 1)->count();
        $codes_unused = $codes->where('status', 0)->count();

        $data = [
            'codes_count' => $codes_count,
            'codes_used' => $codes_used,
            'codes_unused' => $codes_unused
        ];

        return $this->sendResponse($data, 'Codes count retrieved successfully.');
    }
}


