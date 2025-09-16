<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;   // ✅ add this line

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'  => 'required|string',
            'customer_email' => 'required|email',
            'items'          => 'required|array',
            'total'          => 'required|numeric'
        ]);

        $order = Order::create($data);
        return response()->json($order, 201);
    }
}
