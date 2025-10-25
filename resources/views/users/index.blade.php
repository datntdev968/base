<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />


    @stack('styles')
</head>
<style>
    /* Tạo khoảng cách đều giữa các nút và input */
    .date-range {
        border-radius: 0.375rem;
    }
</style>

<body>

    <main class="container">

        <x-date-range-filter :showDateFilter="true" />

        <a class="btn btn-success" href="{{ route('export') }}">Xuất Excel</a>

        <form action="{{route('import')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required>
            <button type="submit" class="btn btn-primary">Import</button>
        </form>


        {{-- <div class="ck-editor">
            <textarea name="content" id="editor"></textarea>
        </div> --}}

    </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>

    <script>
        const BASE_URL = "{{ url('/') }}";
    </script>


    <script>
        $(document).ready(function() {

            let table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('users.index') }}',
                    data: function(d) {
                        let dateRange = $('.date-range').val().split(' - ');
                        d.start_date = dateRange[0] ? moment(dateRange[0], 'MMMM DD, YYYY HH:mm')
                            .format('YYYY-MM-DD') : null;
                        d.end_date = dateRange[1] ? moment(dateRange[1], 'MMMM DD, YYYY HH:mm').format(
                            'YYYY-MM-DD') : null;
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                    }
                ],
                order: [[0, 'desc']]
            });

            // Filter button
            $('#filter').click(function() {
                table.draw();
            });

            $('#reset').click(function() {
                $('.date-range').val('');
                table.draw();
            });
        })
    </script>

    @stack('scripts')
</body>

</html>
