<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Milon\Barcode\Facades\DNS1DFacade;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    public function lookupForm()
    {
        return view('orders.lookup');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'barcode' => 'required',
        ]);

        $order = Order::where('barcode', $request->barcode)->first();

        if (!$order) {
            return back()->with('error', 'Không tìm thấy đơn hàng');
        }

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function ajaxLookup(Request $request)
    {
        $request->validate([
            'barcode' => 'required',
        ]);

        $order = Order::where('barcode', $request->barcode)->first();

        if (!$order) {
            return response()->json(['error' => 'Không tìm thấy đơn hàng'], 404);
        }

        return response()->json([
            'id' => $order->id,
            'barcode' => $order->barcode,
            'customer_name' => $order->customer_name,
            'total_price' => number_format($order->total_price),
            'created_at' => $order->created_at->format('d/m/Y H:i'),
            'barcode_html' => DNS1DFacade::getBarcodeHTML($order->barcode, 'C128'),
        ]);
    }

    public function downloadBarcode(Request $request)
    {
        $barcode = $request->get('barcode');

        // Tạo ảnh PNG từ Barcode
        $barcodeImage = DNS1DFacade::getBarcodePNG($barcode, 'C128');

        // Decode base64 image
        $imageData = base64_decode($barcodeImage);

        // Trả về response tải về
        return response($imageData)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="barcode-' . $barcode . '.png"');
    }
}
