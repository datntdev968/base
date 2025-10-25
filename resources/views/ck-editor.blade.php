<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>
    <!-- Thêm liên kết đến Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Thêm liên kết đến Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
    <style>
        #file-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .image-container {
            position: relative;
            width: 100px;
            height: 100px;
            border: 2px solid #ccc;
            border-radius: 5px;
            overflow: hidden;
            transition: border-color 0.3s ease;
        }

        .image-container:hover {
            border-color: #007bff;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.5);
            opacity: 0;
            transition: opacity 0.3s ease;
        } */

        /* .image-container:hover .overlay {
            opacity: 1;
        } */

        .delete-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.8);
            padding: 7px 10px;
            border-radius: 50%;
            display: none;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .image-container:hover .delete-icon {
            display: block;
        }

        /* Thêm CSS cho hover thùng rác */
        .delete-icon:hover {
            background-color: red;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container my-4">

        <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(400)->generate('Hello')) !!}" alt="">

        <form action="" method="post">
            @csrf

            <div class="ck-editor">
                <textarea name="content" class="form-control" id="editor"></textarea>
            </div>

            <div class="input-file mt-4">
                <button id="file-picker" type="button" class="btn btn-primary">Chọn ảnh</button>
                <div id="file-list" class="mt-3">

                </div>
            </div>



            <button class="btn btn-primary mt-4" type="submit">Submit</button>
        </form>
    </div>

    <script>
        const BASE_URL = "{{ url('/') }}";
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    {{-- <script src="{{ asset('ckfinder_php_3.7.0/ckfinder/ckfinder.js') }}"></script> --}}

    <script>
        $('[data-fancybox="gallery"]').fancybox({
            buttons: [
                "zoom",
                "close",
                "share",
                "slideShow",
                "fullScreen",
                "download",
                "thumbs",
            ],
            loop: true, // Lặp lại gallery
        });

        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $(document).ready(function() {

            // Tạo trình soạn thảo CKEditor
            CKEDITOR.replace('editor', {
                // filebrowserImageUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
                filebrowserUploadMethod: 'form',
            });

            // Sự kiện click vào nút chọn ảnh
            $('#file-picker').on('click', function() {
                CKFinder.popup({
                    chooseFiles: true,
                    onInit: function(finder) {
                        finder.on('files:choose', function(evt) {
                            const files = evt.data.files;

                            files.forEach(function(file) {
                                const imageUrl = file.getUrl();

                                // Thêm mỗi ảnh vào danh sách với Fancybox
                                const html = `
                                    <div class="image-container">
                                        <input type="hidden" name="images[]" value="${imageUrl}">
                                        <a href="${imageUrl}" data-fancybox="gallery">
                                            <img src="${imageUrl}" alt="Image">
                                        </a>
                                        <div class="overlay"></div>
                                        <div class="delete-icon" onclick="deleteImage(this)">
                                            <i class="bi bi-trash"></i>
                                        </div>
                                    </div>
                                `;
                                $('#file-list').append(html);
                            });
                        });
                    }
                });
            });
        });

        // Hàm xóa ảnh
        function deleteImage(element) {
            $(element).parent().remove();
        }
    </script>

    <!-- Thêm liên kết đến Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
