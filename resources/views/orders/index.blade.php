<h2>Danh sách đơn hàng</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Mã đơn</th>
        <th>Barcode</th>
        <th>Trạng thái</th>
    </tr>
    @foreach ($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->order_code }}</td>
            <td>
                <a href="{{ route('download.barcode', ['barcode' => $order->barcode]) }}"
                    download="barcode-{{ $order->barcode }}.png">
                    {!! DNS1D::getBarcodeHTML($order->barcode, 'C128') !!}
                </a><br>
                {{ $order->barcode }}
            </td>
            <td>{{ $order->status }}</td>
        </tr>
    @endforeach
</table>
