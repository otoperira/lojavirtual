<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('payment.index', compact('order'));
    }

    public function store(Request $request, $orderId)
    {
        $request->validate(['method' => 'required']);

        Payment::create([
            'order_id' => $orderId,
            'method'   => $request->method,
            'status'   => 'pending',
        ]);

        Order::findOrFail($orderId)->update(['status' => 'confirmed']);

        return redirect()->route('orders.show', $orderId)->with('success', 'Pedido confirmado!');
    }
}