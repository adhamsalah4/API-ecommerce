<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(){
        $order = Order::all();
           $data = [
            "msg" => 'return all data',
            "status" => "200",
            "total" => $order->count(),
            "data" => $order
        ];
        return response()->json($data);
    }
      public function show($id){
        $orders = Order::find($id);
         if($orders){

            $data = [
           "msg" => 'return all data',
           "status" => "200",
           "total" => $orders->count(),
           "data" => $orders
        ];
        }else{
         $data = [
           "msg" => 'No such id',
           "status" => "201",
           "total" => Null,
           "data" => Null
        ];
        }
        return response()->json($data);
    }
    

}
