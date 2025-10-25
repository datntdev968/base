<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Gemini AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <style>
        #response {
            white-space: pre-line;
        }
    </style>
</head>

<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg p-4 w-100" style="max-width: 500px;">
        <h2 class="text-center mb-3">Chat với Gemini AI</h2>
        <textarea id="prompt" class="form-control mb-2" placeholder="Nhập câu hỏi của bạn..."></textarea>
        <button id="sendButton" class="btn btn-primary w-100">Gửi</button>
        <button id="applyButton" class="btn btn-success w-100 mt-2 d-none">Áp dụng</button>
        <div id="response" class="mt-3 p-3 bg-light border rounded d-none"></div>
        <div id="editor" class="mt-3"></div>
    </div>

    <script>
        let editor;
        ClassicEditor.create(document.querySelector('#editor')).then(createdEditor => {
            editor = createdEditor;
        }).catch(error => console.error(error));

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#sendButton').click(function() {
                let prompt = $('#prompt').val();
                let responseDiv = $('#response');
                let sendButton = $('#sendButton');
                let applyButton = $('#applyButton');

                if (!prompt) {
                    alert("Vui lòng nhập câu hỏi!");
                    return;
                }

                sendButton.prop('disabled', true).addClass('disabled');
                responseDiv.text("Đang xử lý...").removeClass('d-none');

                $.post("{{ route('gemini.ask') }}", {
                    prompt: prompt
                }, function(response) {
                    if (response && response.candidates && response.candidates.length > 0) {
                        let text = response.candidates[0].content.parts[0].text;
                        let formattedText = text.replace(/\n/g, "<br>");

                        typeEffect(responseDiv, text, 20, function() {
                            sendButton.prop('disabled', false).removeClass('disabled');
                            applyButton.removeClass('d-none');
                        });
                    } else {
                        responseDiv.text("Không có kết quả từ API!");
                        sendButton.prop('disabled', false).removeClass('disabled');
                    }
                }).fail(function(error) {
                    console.error("Lỗi khi gọi API:", error);
                    responseDiv.text("Lỗi khi gọi API!");
                    sendButton.prop('disabled', false).removeClass('disabled');
                });
            });

            function typeEffect(element, text, speed = 30, callback) {
                element.text("");
                let index = 0;

                function typeChar() {
                    if (index < text.length) {
                        element.append(text.charAt(index));
                        index++;
                        setTimeout(typeChar, speed);
                    } else if (callback) {
                        callback();
                    }
                }
                typeChar();
            }

            $('#applyButton').click(function() {
                let responseDiv = $('#response');
                let content = responseDiv.html().replace(/<br\s*\/?>/g, '\n');
                editor.setData(content.replace(/\n/g, '<br>'));
                $(this).addClass('d-none');
            });
        });
    </script>
</body>

</html>
