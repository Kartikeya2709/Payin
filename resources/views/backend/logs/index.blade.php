@extends('backend.layout.app')
@section('body_content')
    <div class="container">
        <h2>Laravel Logs</h2>

        <div class="mb-3">
            <label for="logFile" class="form-label">Select Log File</label>
            <select id="logFile" class="form-select">
                @foreach ($logFileNames as $logFile)
                    <option value="{{ $logFile }}">{{ $logFile }}</option>
                @endforeach
            </select>
        </div>

        <!-- Log output goes here -->
        <div id="log-output" class="bg-dark text-light p-3 rounded" style="max-height: 600px; overflow-y: scroll;">
            Loading logs...
        </div>

        <!-- Pagination goes outside -->
        <div id="pagination-wrapper" class="mt-3 text-center table-responsive">
            <!-- Pagination buttons will be injected here -->
        </div>
    </div>
@endsection

@section('script_content')
    <script>
        let currentPage = 1;

        function fetchLogs(file, page = 1) {
            $('#log-output').html('Loading...');
            $('#pagination-wrapper').html('');

            $.get("{{ route('logs.view') }}", {
                file,
                page
            }, function(response) {
                const entries = Object.values(response.entries);
                let logHtml = '';

                entries.forEach(entry => {
                    logHtml += `<div class="mb-1">
                            <span class="badge bg-${getBadge(entry.level)}">${entry.level}</span> 
                            ${entry.message}
                        </div>`;
                });

                $('#log-output').html(logHtml || 'No log entries.');

                // Generate pagination separately
                let paginationHtml = '<nav><ul class="pagination justify-content-center">';
                for (let i = 1; i <= response.last_page; i++) {
                    paginationHtml += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                                  <a href="#" class="page-link" data-page="${i}">${i}</a>
                               </li>`;
                }
                paginationHtml += '</ul></nav>';

                $('#pagination-wrapper').html(paginationHtml);
            }).fail(() => {
                $('#log-output').html('<p class="text-danger">Failed to load log file.</p>');
                $('#pagination-wrapper').html('');
            });
        }


        function getBadge(level) {
            switch (level) {
                case 'ERROR':
                    return 'danger';
                case 'WARNING':
                    return 'warning';
                case 'INFO':
                    return 'info';
                case 'DEBUG':
                    return 'secondary';
                case 'CRITICAL':
                    return 'dark';
                default:
                    return 'light';
            }
        }

        $(document).ready(function() {
            const defaultFile = $('#logFile').val();
            fetchLogs(defaultFile);

            $('#logFile').on('change', function() {
                currentPage = 1;
                fetchLogs($(this).val(), currentPage);
            });

            // Pagination click
            $(document).on('click', '.page-link', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                currentPage = page;
                fetchLogs($('#logFile').val(), page);
            });
        });
    </script>
@endsection
