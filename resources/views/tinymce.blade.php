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
    <form method="POST" action="">
        @csrf
        <label for="content">Nội dung:</label>
        <textarea name="content" class="tinymce-editor"></textarea>
        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>

    <script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
    <script>
        tinymce.init({
            selector: 'textarea.tinymce-editor',
            height: 500,
            plugins: [
                'advlist anchor autolink autoresize autosave charmap code codesample directionality',
                'emoticons fullscreen image importcss insertdatetime link lists media nonbreaking',
                'pagebreak preview print save searchreplace table template visualblocks visualchars wordcount'
            ],
            toolbar: [
                'undo redo | fontselect fontsizeselect formatselect | bold italic underline strikethrough |',
                'alignleft aligncenter alignright alignjustify | bullist numlist | outdent indent |',
                'link image media table | forecolor backcolor emoticons | fullscreen preview code |',
                'insertdatetime charmap codesample pagebreak template'
            ].join(' '),
            file_browser_callback: filemanager.tinyMceCallback,

            menubar: 'file edit view insert format tools table help',
            branding: false,
            image_advtab: true,
            autosave_ask_before_unload: true,
            automatic_uploads: true,
            toolbar_mode: 'sliding',
            content_style: 'body { font-family:Arial,sans-serif; font-size:14px }',
        });
    </script>
</body>

</html>
