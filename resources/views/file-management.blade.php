<!doctype html>
<html lang="en">

<head>
    <title>Media Gallery</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS v5.3.2 -->
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.css" />

    <style>
        .file-management-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s;
        }

        .file-management-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .file-loading-overlay {
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);

            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .file-loading-overlay.show {
            display: flex;
        }

        .loading-dots {
            position: relative;
            width: 80px;
            height: 80px;
            animation: spin 1.2s linear infinite;
        }

        .loading-dots span {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 12px;
            height: 12px;
            margin: -6px;
            border-radius: 50%;
            background: #0d6efd;
        }

        /* đặt 8 chấm trên vòng tròn */
        .loading-dots span:nth-child(1) {
            transform: rotate(0deg) translate(32px);
        }

        .loading-dots span:nth-child(2) {
            transform: rotate(45deg) translate(32px);
        }

        .loading-dots span:nth-child(3) {
            transform: rotate(90deg) translate(32px);
        }

        .loading-dots span:nth-child(4) {
            transform: rotate(135deg) translate(32px);
        }

        .loading-dots span:nth-child(5) {
            transform: rotate(180deg) translate(32px);
        }

        .loading-dots span:nth-child(6) {
            transform: rotate(225deg) translate(32px);
        }

        .loading-dots span:nth-child(7) {
            transform: rotate(270deg) translate(32px);
        }

        .loading-dots span:nth-child(8) {
            transform: rotate(315deg) translate(32px);
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .file-management-popup {
            position: fixed;
            width: 95%;
            height: 90vh;
            z-index: 1050;
            top: 50%;
            left: 50%;
            transform: translate(-50%, calc(-50% - 20px));
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        }

        .file-management-popup.show {
            opacity: 1;
            transform: translate(-50%, -50%);
            visibility: visible;
        }

        #show-result {
            user-select: none;
            /* Ngăn chọn chữ */
        }

        .grid-container {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));

            /* Thay đổi chiều cao cố định */
            height: 100%;
            min-height: 0;
            /* cần để flexbox hoạt động đúng với overflow */
        }

        .grid-container .item {
            background: #f8f9fa;
            position: relative;
            cursor: pointer;
            aspect-ratio: 1/1;
            /* giữ tỷ lệ vuông */
        }

        .check-icon {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
        }

        .breadcrumb a {
            text-decoration: none;
            color: inherit;
        }

        .item.active {
            border: 2px solid #206bc4;
        }

        .item.active small {
            background-color: #206bc4;
            color: #fff;
        }

        .item.active .check-icon {
            width: 24px;
            height: 24px;
            background-color: #206bc4;
            /* nền xanh */
            display: flex !important;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 3px;
        }

        .multiple-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 8px;
        }

        .multiple-grid .preview-item {
            position: relative;
            aspect-ratio: 1 / 1;
            /* luôn là hình vuông */
            overflow: hidden;
            border-radius: 8px;
            /* background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;*/
            box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
        }

        .multiple-grid .preview-item img {
            /* max-width: 100%;
            max-height: 100%;
            object-fit: contain; */
            /* ảnh vừa khung, không bị cắt */


            width: 100%;
            height: 100%;
            object-fit: cover;
            /* ảnh fill đầy, lấy tiêu điểm giữa */
            object-position: center;
            /* (mặc định đã là center, nhưng thêm cho chắc) */
            display: block;
        }

        /* layout fit toàn khung cho single */
        .single-fit img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .preview-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .preview-item:hover .preview-overlay {
            opacity: 1;
        }

        .btn-icon {
            background: rgba(255, 255, 255, 0.85);
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;

            color: black
        }

        .btn-icon:hover {
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* ======================== */
        .upload-box {
            cursor: pointer;
            border: 1.5px dashed #575e6a;
            transition: border-color 0.3s, box-shadow 0.3s;
            border-radius: 4px
        }

        .upload-box:hover {
            border-color: #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.6);
        }

        .upload-box.multiple {
            min-height: 180px;
        }

        .upload-box.single {
            width: 100%;
            aspect-ratio: 1 / 1;
        }

        #info-panel.hidden {
            flex: 0 0 0 !important;
            max-width: 0 !important;
            opacity: 0;
            overflow: hidden;
        }

        #gallery-panel.full {
            flex: 1 1 100%;
        }

        #toggle-icon {
            transition: transform 0.3s ease;
        }

        #toggle-icon.flipped {
            transform: scaleX(-1);
        }

        .no-files-placeholder {
            user-select: none;
            pointer-events: none;
        }

        .no-files-placeholder {
            position: absolute;
            top: 50%;
            left: 50%;
            animation: fadeIn 0.4s ease forwards;
            transform: translate(-50%, -50%) scale(0.9);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.9);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .form-check-description {
            color: #6c7a91;
            display: block;
            font-size: .75rem;
            margin-top: .25rem
        }

        /* ======================== */

        /* Áp dụng cho toàn trang */
        ::-webkit-scrollbar {
            width: 6px;
            /* chiều rộng thanh dọc */
            height: 6px;
            /* chiều cao thanh ngang */
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            /* màu nền track */
        }

        ::-webkit-scrollbar-thumb {
            background: #bbb;
            /* màu thanh kéo */
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #888;
        }

        /* Firefox */
        * {
            scrollbar-width: thin;
            /* small */
            scrollbar-color: #bbb #f1f1f1;
            /* thumb track */
        }
    </style>
</head>

<body class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="w-75">
        <x-input-file name="image" multiple />
    </div>

    <x-file-management />

    <script>
        var BASE_URL = "{{ config('app.url') }}"
    </script>

    <script src="{{ asset('jquery.min.js') }}"></script>
    <script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            hideScrollbar: false,
            Thumbs: false,
            Toolbar: {
                display: ["close"],
            },
        });
    </script>
    <script src="{{ asset('file-management.js') }}"></script>
    </script>
</body>

</html>
