<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::with('orderDetails.book')
                ->where('user_id', auth()->id())
                ->latest()
                ->get()
        );
    }

    public function show($id)
    {
        return response()->json(
            Order::with('orderDetails.book')
                ->where('user_id', auth()->id())
                ->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone'            => 'required|string',
            'items'            => 'required|array|min:1',
            'items.*.book_id'  => 'required|exists:books,id',
            'items.*.qty'      => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($request) {
            $total = 0;
            $details = [];

            foreach ($request->items as $item) {
                $book = Book::findOrFail($item['book_id']);
                $subtotal = $book->price * $item['qty'];
                $total += $subtotal;

                $details[] = [
                    'book_id'  => $book->id,
                    'price'    => $book->price,
                    'qty'      => $item['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id'          => auth()->id(),
                'total_price'      => $total,
                'shipping_address' => $request->shipping_address,
                'phone'            => $request->phone,
                'status'           => 'pending',
            ]);

            foreach ($details as $detail) {
                $order->orderDetails()->create($detail);
            }

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat',
            'order'   => $order->load('orderDetails.book'),
        ], 201);
    }

    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan',
        ]);
    }
}