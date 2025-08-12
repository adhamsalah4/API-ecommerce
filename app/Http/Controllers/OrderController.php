<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function all()
    {
        $orders = Order::all();
        return view('orders.all', ['aa' => $orders]);
    }
     public function delete($id){
     $order = Order::findOrFail($id);
     $order->delete();
     return redirect()->route('order.all')->with('massege_order','deleted successfully');
    }
}
