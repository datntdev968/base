<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @FilemanagerScript
</head>

<body>
    <textarea name="" id="editor" cols="30" rows="10"></textarea>

    <script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
    <script>
        window.onload = function() {
            tinymce.init({
                selector: '#editor',
                branding: false,
                height: 300,
                plugins: 'image',
                file_browser_callback: filemanager.tinyMceCallback
            });
        }
    </script>
</body>

</html>
