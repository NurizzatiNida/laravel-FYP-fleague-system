@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Schedule
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Deleted Schedule</small>
                    </h1>
                </div>
            </div>
        </div>

        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card card-xl-stretch mb-5 mb-xl-8">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title fw-bolder fs-3 mb-1">Deleted Schedule</h3>
                    </div>

                    <!-- Table -->
                    <div class="card-body py-3">
                        <div class="table-responsive">
                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Type</th>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Venue</th>
                                        <th>Status</th>
                                        <th>Deleted At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($deletedSchedules as $index => $schedule)
                                        <tr>
                                            <td>{{ $deletedSchedules->firstItem() + $index }}</td>
                                            <td>{{ ucfirst($schedule->type) }}</td>
                                            <td>{{ $schedule->name }}</td>
                                            <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d-m-Y') }}</td>
                                            <td>{{ $schedule->time ? \Carbon\Carbon::parse($schedule->time->time)->format('h:i A') : 'N/A' }}</td>
                                            <td>{{ $schedule->venue }}</td>
                                            <td>{{ ucfirst($schedule->status) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($schedule->deleted_at)->format('d-m-Y H:i:s') }}</td>
                                            <td>
                                                <!-- Restore Button -->
                                                <a href="{{ route('restoreSchedule', $schedule->schedule_id) }}" 
                                                   class="btn btn-sm btn-success">Restore</a>

                                                <!-- Permanently Delete Button -->
                                                <form action="{{ route('permanentlyDeleteSchedule', $schedule->schedule_id) }}" 
                                                      method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure to delete permanently?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">No deleted schedules found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end">
                            {{ $deletedSchedules->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        function fetch_data(query = '', page = 1) {
            $.ajax({
                url: "{{ route('searchDeletedSchedules') }}",
                method: 'GET',
                data: {
                    query: query,
                    page: page
                },
                dataType: 'json',
                success: function(data) {
                    $('#schedule_table').html(data.table_data);
                    $('#pagination').html(data.pagination);
                }
            });
        }

        $(document).ready(function() {
            fetch_data();

            $(document).on('keyup', '#search', function() {
                var query = $(this).val();
                fetch_data(query);
            });

            $(document).on('click', '.pagination a', function(event) {
                event.preventDefault();
                var query = $('#search').val();
                var page = $(this).attr('href').split('page=')[1];
                fetch_data(query, page);
            });
        });
    </script>
@endsection
