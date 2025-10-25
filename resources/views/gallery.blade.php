<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="form-group mb-3">
        <div class="input-images pb-3"></div>
    </div>

    <script>
          @if (isset($images))
                let preloaded = @json($images);
            @else
                let preloaded = [];
            @endif

            console.log(preloaded);


            $('.input-images').imageUploader({
                preloaded: preloaded,
                imagesInputName: 'images',
                preloadedInputName: 'old',
                maxSize: 2 * 1024 * 1024,
                maxFiles: 15,
            });
    </script>
</body>
</html>
