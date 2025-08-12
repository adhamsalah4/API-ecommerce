<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $product =  Product::all();
        $data = [
            "msg" => 'return all data',
            "status" => "200",
            "total" => $product->count(),
            "data" => $product
        ];
        return response()->json($data);
    }

    public function show($id)
    {

        $products = Product::find($id);
        if ($products) {

            $data = [
                "msg" => 'return all data',
                "status" => "200",
                "total" => $products->count(),
                "data" => $products
            ];
        } else {
            $data = [
                "msg" => 'No such id',
                "status" => "201",
                "total" => Null,
                "data" => Null
            ];
        }
        return response()->json($data);
    }
    public function delete(Request $request)
    {
        $id = $request->id;
        $product = Product::find($id);

        if ($product) {
            $product->delete();

            $data = [
                "msg" => 'Product deleted successfully',
                "status" => 200,
                "total" => null,
                "data" => null
            ];
        } else {
            $data = [
                "msg" => 'No such product with this ID',
                "status" => 404,
                "total" => null,
                "data" => null
            ];
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'id' => 'required',
            'name' => 'required|min:3|max:255',
            'description' => 'required|min:3|max:255',
            'price' => 'required',
            'stock' => 'required'
        ]);
        if ($validatedData->fails()) {
            $data =
                [
                    'msg' => 'not found',
                    'status' => 100,
                    'validator' => $validatedData->errors(),

                ];
            return response()->json($data);
        }
        $new = Product::create([
            'id' => $request->id,
            'name' => $request->name,
            'description' => $request->des,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);
        $data =
            [
                'msg' => 'get products',
                'status' => 100,
                'total' => 1,
                'data' =>  $new,
            ];
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $edit = $request->old_id;
        $data = Product::find($edit);
        if ($data) {
            $data->update([
                'id' => $request->id,
                'name' => $request->name,
                'description' => $request->des,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);
            $data =
                [
                    'msg' => 'updated sucssfully',
                    'status' => 100,
                    'validator' => $data,

                ];
            return response()->json($data);
        } else {
            $data =
                [
                    'msg' => 'not such',
                    'status' => 100,
                    'validator' => null,

                ];
            return response()->json($data);
        }
    }
}
