<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
class OrderController extends Controller
{
    public function store(Request $request) {
        DB::transaction(function () use ($request) {
            // Lưu thông tin chung đơn hàng
            $order = Order::create([
               'user_id' => Auth::id(),
                'total_price' => $request->total_price,
                'status' => 'Đang chờ',
                'payment_method' => $request->payment_method
            ]);

            // Lưu từng váy khách đã chọn
            foreach ($request->items as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price']
                ]);
            }
        });
        return redirect('/')->with('msg', 'Đặt hàng thành công!');
    }
}
