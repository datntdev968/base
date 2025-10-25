<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quét Mã Vạch Đơn Hàng</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
    <style>
        #scanner-container {
            width: 600px;
            height: 400px;
            margin: 0 auto;
            border: 2px solid black;
        }
    </style>
</head>

<body>

    <h2 style="text-align: center;">Quét mã vạch đơn hàng</h2>

    <div id="scanner-container"></div>

    <div id="order-info" style="margin-top: 20px; text-align: center;">
        <h3>Thông tin đơn hàng:</h3>
        <div id="order-details"></div>
    </div>

    <script>
        Quagga.init({
            inputStream: {
                name: "Live",
                type: "LiveStream",
                target: document.querySelector('#scanner-container'),
                constraints: {
                    width: 600,
                    height: 400,
                    facingMode: "environment" // Sử dụng camera sau nếu có
                },
            },
            decoder: {
                readers: [
                    "code_128_reader",
                    "ean_reader",
                    "ean_8_reader",
                    "upc_reader",
                    "upc_e_reader",
                    "code_39_reader",
                    "code_39_vin_reader",
                    "codabar_reader",
                    "i2of5_reader",
                    "2of5_reader",
                    "code_93_reader"
                ] // Hỗ trợ nhiều loại barcode
            },
            debug: {
                drawBoundingBox: true,
                showFrequency: true,
                drawScanline: true,
                showPattern: true
            }
        }, function(err) {
            if (err) {
                console.error(err);
                return;
            }
            console.log("QuaggaJS đã khởi chạy thành công!");
            Quagga.start();
        });

        Quagga.onDetected(function(data) {
            const barcode = data.codeResult.code;
            console.log("Mã vạch phát hiện: ", barcode);

            // Gửi AJAX để lấy thông tin đơn hàng
            $.ajax({
                url: "{{ route('fetch.order') }}",
                type: 'POST',
                data: {
                    barcode: barcode,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status === 'success') {
                        const order = response.data;
                        $('#order-details').html(`
                        <p>Mã Đơn Hàng: ${order.id}</p>
                        <p>Tên Khách Hàng: ${order.customer_name}</p>
                        <p>Số Điện Thoại: ${order.customer_phone}</p>
                        <p>Địa Chỉ: ${order.customer_address}</p>
                        <p>Tổng Tiền: ${order.total_price} VND</p>
                    `);
                    }
                },
                error: function() {
                    $('#order-details').html(`<p style="color:red;">Không tìm thấy đơn hàng!</p>`);
                }
            });
        });
    </script>

</body>

</html>
