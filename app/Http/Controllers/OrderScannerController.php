<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Milon\Barcode\Facades\DNS1DFacade;

class OrderScannerController extends Controller
{
    public function index()
    {
        return view('scanner');
    }

    public function fetchOrder(Request $request)
    {
        $order = Order::where('barcode', $request->barcode)->first();

        if ($order) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'code' => $order->order_code,
                    'barcode' => DNS1DFacade::getBarcodeHTML($order->barcode, 'C128'),
                    'status' => $order->status
                ]
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Không tìm thấy đơn hàng!'
        ], 404);
    }
}
