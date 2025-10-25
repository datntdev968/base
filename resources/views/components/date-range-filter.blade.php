<div class="row my-4">
    @if ($showDateFilter)
        <div class="col-md-8">
            <div class="input-group">
                <input name="date" type="text" class="form-control date-range"
                    placeholder="Ngày bắt đầu - Ngày kết thúc" autocomplete="off" value="{{ request()->date }}">
            </div>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button id="filter" class="btn btn-success w-50">Filter</button>
            <button id="reset" class="btn btn-warning w-50">Reset</button>
        </div>
    @endif


</div>

<table id="users-table" class="table table-striped table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
        </tr>
    </thead>
</table>


@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css">
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>

    <script>

        $(document).ready(function() {
            const datePicker = $('.date-range').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                },
                showDropdowns: true,
                ranges: {
                    'Hôm nay': [moment(), moment()],
                    'Hôm qua': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '7 ngày trước': [moment().subtract(6, 'days'), moment()],
                    '15 ngày trước': [moment().subtract(14, 'days'), moment()],
                    '30 ngày trước': [moment().subtract(30, 'days'), moment()],
                    'Tháng này': [moment().startOf('month'), moment().endOf('month')],
                    'Tháng trước': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')],
                    '6 tháng trước': [moment().subtract(6, 'months').startOf('month'), moment().endOf(
                        'month')],
                    'Năm nay': [moment().startOf('year'), moment().endOf('year')],
                },
                maxDate: moment()
            });

            $('.date-range').on('apply.daterangepicker', (event, picker) => {
                $(event.target).val(picker.startDate.format('MMMM DD, YYYY HH:mm') + ' - ' + picker.endDate
                    .format('MMMM DD, YYYY HH:mm'));
            });


        });
    </script>
@endpush

@push('styles')
    a
@endpush
