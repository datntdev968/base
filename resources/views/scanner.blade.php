<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quét Mã Vạch Đơn Hàng</title>
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

<body>

    <h2>Quét mã vạch đơn hàng</h2>

    <div id="reader" style="width:500px;"></div>

    <div id="order-info" style="margin-top: 20px;">
        <h3>Thông tin đơn hàng:</h3>
        <div id="order-details"></div>
    </div>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        const onScanSuccess = (decodedText) => {
            console.log(`Barcode found: ${decodedText}`);

            $.ajax({
                url: "{{ route('fetch.order') }}",
                type: 'POST',
                data: {
                    barcode: decodedText,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status === 'success') {
                        const order = response.data;
                        $('#order-details').html(`
                        <p>Mã đơn hàng: ${order.code}</p>
                        <p>Mã vạch: ${order.barcode}</p>
                        <p>Trạng thái: ${order.status}</p>
                    `);
                    }
                },
                error: function(err) {
                    $('#order-details').html(`<p style="color:red;">Không tìm thấy đơn hàng!</p>`);
                }
            });
        };

        const html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: 250
            }
        );
        html5QrcodeScanner.render(onScanSuccess);
    </script>

</body>

</html>
