<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Code;
use Illuminate\Http\Request;
use App\Models\Product;
use Validator;


class ProductController extends BaseController
{

    public $keyword = 'KP';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::paginate();
        //Count codes attached to each product
        foreach($products as $product){
            $product->codes_count = Code::where('product_id', $product->id)->count();
        }

        return $this->sendResponse($products, 'Products retrieved successfully.');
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
            'description' => 'required',
            'liters' => 'required',
            'code' => 'required',
            'points' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        $input['code'] = $this->keyword . $input['code'];

        //Check if code already exists
        $product = Product::where('code', $input['code'])->first();
        if($product){
            return $this->sendError('Code already exists.');
        }
        $product = Product::create($input);
        return $this->sendResponse($product->toArray(), 'Product created successfully.');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (is_null($product)) {
            return $this->sendError('Product not found.');
        }

        return $this->sendResponse($product->toArray(), 'Product retrieved successfully.');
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
            'name' => 'required',
            'description' => 'required',
            'liters' => 'required',
            'code' => 'required',
            'points' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $product = Product::find($id);
        if (is_null($product)) {
            return $this->sendError('Product not found.');
        }

        $product->name = $input['name'];
        $product->description = $input['description'];
        $product->liters = $input['liters'];
        $product->code = $input['code'];
        $product->points = $input['points'];
        $product->save();

        return $this->sendResponse($product->toArray(), 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (is_null($product)) {
            return $this->sendError('Product not found.');
        }

        $product->delete();

        return $this->sendResponse($id, 'Product deleted successfully.');
    }

    public function checkProductCode($code)
    {
        //Check if code already exists
        $product = Product::where('code', $code)->first();
        if($product){
            return $this->sendError('Code already exists.');
        }
        return $this->sendResponse($code, 'Code is available.');
    }
}
