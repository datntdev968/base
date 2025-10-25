<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderScanController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        $order = Order::where('barcode', $request->barcode)->first();

        if (!$order) {
            return back()->with('error', 'Không tìm thấy đơn hàng.');
        }

        $nextStatus = $this->getNextStatus($order->status);

        if (!$nextStatus) {
            return back()->with('error', 'Đơn hàng đã ở trạng thái cuối cùng.');
        }

        $order->status = $nextStatus;
        $order->save();

        return back()->with('success', 'Đã cập nhật đơn hàng sang trạng thái: ' . $nextStatus);
    }

    private function getNextStatus($currentStatus)
    {
        $statuses = [
            'chờ xác nhận',
            'đã xác nhận',
            'chờ sản xuất',
            'đang sản xuất',
            'hoàn thành',
        ];

        $index = array_search($currentStatus, $statuses);

        return $statuses[$index + 1] ?? null;
    }
}
