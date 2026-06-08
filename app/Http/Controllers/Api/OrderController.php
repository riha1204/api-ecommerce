<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('orderDetails.book')
            ->where('user_id', auth()->id())
            ->get();
    }

    public function store(Request $request)
    {
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $request->total_price,
            'shipping_address' => $request->shipping_address,
            'phone' => $request->phone,
            'status' => 'pending'
        ]);

        foreach ($request->books as $book) {

            OrderDetail::create([
                'order_id' => $order->id,
                'book_id' => $book['book_id'],
                'price' => $book['price'],
                'qty' => $book['qty'],
                'subtotal' => $book['subtotal']
            ]);
        }

        return response()->json([
            'message' => 'Pesanan berhasil dibuat'
        ]);
    }
}