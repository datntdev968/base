<h1>Tra cứu đơn hàng bằng mã vạch</h1>

@if (session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<form method="POST" action="{{ route('orders.lookup') }}" id="barcodeForm">
    @csrf
    <input type="text" name="barcode" id="barcodeInput" placeholder="Quét hoặc gõ mã..." autofocus>
</form>

<script>
    document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('barcodeForm').submit();
        }
    });
</script>
