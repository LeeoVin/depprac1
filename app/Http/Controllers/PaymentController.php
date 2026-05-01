<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.rice')->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::with('rice')->get();
        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'status' => 'required'
        ]);

        $order = Order::findOrFail($request->order_id);

        Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total,
            'status' => $request->status
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully');
    }
}