@extends('backend.layout.app')
@section('body_content')
    <div class="container">
        <h2>Select Table</h2>
        <select id="table-select" class="form-control mb-3">
            <option value="">-- Select Table --</option>
            @foreach ($tableNames as $table)
                <option value="{{ $table }}">{{ $table }}</option>
            @endforeach
        </select>

        <input type="text" id="search-input" class="form-control mb-3" placeholder="Search...">

        <div id="table-data" class="mt-4"></div>
    </div>
@endsection
@section('script_content')
    <script>
        let currentPage = 1;

        function fetchTableData(page = 1) {
            const table = $('#table-select').val();
            const search = $('#search-input').val();
            if (!table) return $('#table-data').html('');

            $.post("{{ route('fetch.table.data') }}", {
                table,
                search,
                page,
                _token: '{{ csrf_token() }}'
            }, function(response) {
                let html = `<div class="card-datatable table-responsive">
                                <table class="datatables-users table border-top dataTable no-footer dtr-column" id="" aria-describedby="">`;
                html += '<thead><tr><th>#</th>';
                response.columns.forEach(col => {
                    html += `<th>${col}</th>`;
                });
                html += '</tr></thead><tbody>';

                response.rows.forEach((row, i) => {
                    html += `<tr><td>${(i + 1) + ((response.current_page - 1) * 10)}</td>`;
                    response.columns.forEach(col => {
                        html += `<td>${row[col]}</td>`;
                    });
                    html += '</tr>';
                });

                html += '</tbody></table></div>';

                // Pagination Links
                html += '<nav><ul class="pagination">';
                for (let i = 1; i <= response.last_page; i++) {
                    html += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                        <a href="#" class="page-link" data-page="${i}">${i}</a>
                     </li>`;
                }
                html += '</ul></nav>';

                $('#table-data').html(html);
            });
        }

        // Trigger when table or search input changes
        $('#table-select, #search-input').on('change keyup', function() {
            currentPage = 1;
            fetchTableData();
        });

        // Handle pagination click
        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) {
                currentPage = page;
                fetchTableData(page);
            }
        });
    </script>
@endSection
