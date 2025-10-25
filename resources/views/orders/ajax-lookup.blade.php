<h1>Tra cứu đơn hàng bằng mã vạch (AJAX)</h1>

<input type="text" id="barcodeInput" placeholder="Quét hoặc gõ mã..." autofocus>
<div id="result"></div>

<script>
    const input = document.getElementById('barcodeInput');
    const result = document.getElementById('result');

    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            lookupBarcode(this.value);
            this.value = '';
        }
    });

    function lookupBarcode(barcode) {
        fetch("{{ route('orders.ajaxLookup') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    barcode: barcode
                })
            })
            .then(response => {
                if (!response.ok) throw response;
                return response.json();
            })
            .then(data => {
                result.innerHTML = `
                <h3>Chi tiết đơn hàng:</h3>
                <p><strong>Mã:</strong> ${data.barcode}</p>
                <div>${data.barcode_html}</div>
                <p><strong>Khách hàng:</strong> ${data.customer_name}</p>
                <p><strong>Tổng tiền:</strong> ${data.total_price} VNĐ</p>
                <p><strong>Ngày tạo:</strong> ${data.created_at}</p>
            `;
            })
            .catch(async (error) => {
                let errorMsg = 'Lỗi không xác định';
                try {
                    const errData = await error.json();
                    errorMsg = errData.error || errorMsg;
                } catch {}
                result.innerHTML = `<p style="color:red">${errorMsg}</p>`;
            });
    }
</script>
