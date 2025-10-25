<h1>Chi tiết đơn hàng</h1>

<p><strong>Mã barcode:</strong> {{ $order->barcode }}</p>

{!! DNS1D::getBarcodeHTML($order->barcode, 'C128') !!}

<p><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
<p><strong>Tổng tiền:</strong> {{ number_format($order->total_price) }} VNĐ</p>
<p><strong>Ngày tạo:</strong> {{ $order->created_at }}</p>

<a href="{{ route('orders.lookupForm') }}">Quay lại tra cứu</a>
