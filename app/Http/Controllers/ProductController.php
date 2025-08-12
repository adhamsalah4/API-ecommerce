<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
   public function all()
    {
        $product = Product::all();
        return view('products.all', ['aa' => $product]);
    }
     public function delete($id){
     $product = Product::findOrFail($id);
     $product->delete();
     return redirect()->route('product.all')->with('massege_product','deleted successfully');
    }
      public function create(){
        return view('products.create');
    }
    public function store(Request $request){
        $request->validate([
            'id'=>'required',
            'name' => 'required|min:3|max:255',
            'des'=>' min:3|max:255',
            'price'=>'required|',
            'stock'=>'required'


        ]);
       Product::create([
           'id'=>$request->id,
           'name'=>$request->name,
           'description'=>$request->des,
           'price' => $request->price,
           'stock'=>$request->stock,
        ]);


     return redirect()->route('product.all')->with('massege_product','created successfully');


    }
    public function edit($id){
        $product = Product::findOrFail($id);
        return view('products.edit',['edit'=>$product]);
    }
    public function update(Request $request){

        $edit = $request->old_id;
        $data = Product::findOrFail($edit);
          $request->validate([
             'id' => [
            'required',
            Rule::unique('products')->ignore($edit)
        ],
            'name' => 'required|min:3|max:255',
            'description'=>'required|min:3|max:255',
            'price'=>'required',
            'stock'=>'required'

        ]);

        $data->update([
           'id'=>$request->id,
           'name'=>$request->name,
           'description' => $request->description,
           'price'=>$request->price,
           'stock'=>$request->stock,
        ]);
        return redirect()->route('product.all')->with('massege_product','updated successfully');
    }
}
