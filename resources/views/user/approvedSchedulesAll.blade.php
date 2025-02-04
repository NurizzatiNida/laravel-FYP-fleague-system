@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!-- Toolbar and other content -->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="row gy-5 g-xl-12">
                    <div class="col-xl-12">
                        <div class="card card-xl-stretch mb-5 mb-xl-8">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bolder fs-3 mb-1">All Completed Schedules</span>
                                </h3>
                                <!-- Schedule Type Filter -->
                                <div class="d-flex justify-content-end">
                                    <select id="scheduleTypeFilter" class="form-select w-auto">
                                        <option value="all">All Types</option>
                                        <option value="Training">Training</option>
                                        <option value="Match">Match</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body py-3">
                                <div class="table-responsive">
                                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                        <thead>
                                            <tr class="fw-bolder text-muted">
                                                <th>No</th>
                                                <th>Type</th>
                                                <th>Name</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Group</th>
                                                <th>Venue</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="approvedschedule_table">
                                            @forelse($paginatedSchedules as $index => $schedule)
                                                <tr data-type="{{ $schedule->type }}">
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $schedule->type }}</td>
                                                    <td>{{ $schedule->name }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d-m-Y') }}</td>
                                                    <td>{{ $schedule->time->time ?? 'N/A' }}</td>
                                                    <td>{{ $schedule->group->name ?? 'N/A' }}</td>
                                                    <td>{{ $schedule->venue }}</td>
                                                    <td>
                                                    <span class="badge {{ $schedule->status == 'Approved' ? 'badge-light-success' : 'badge-light-warning' }}">
                                                        {{ $schedule->status == 'Approved' ? 'Completed' : ucfirst($schedule->status) }}
                                                    </span>

                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary view-players" data-id="{{ $schedule->id }}">View Attendance</button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center">No Completed schedules found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-end">
                                    {{ $paginatedSchedules->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Player Attendance Modal -->
    <div class="modal fade" id="playerAttendanceModal" tabindex="-1" aria-labelledby="playerAttendanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="playerAttendanceModalLabel">Players Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <select id="attendanceFilter" class="form-select" aria-label="Filter Attendance">
                            <option value="All" selected>Show All</option>
                            <option value="Present">Show Present</option>
                            <option value="Absent">Show Absent</option>
                            <option value="Pending">Show Pending</option>
                        </select>
                    </div>
                    <div id="player-attendance-content" class="table-responsive">
                        <!-- Player attendance data will load here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Schedule Type Filter
            document.getElementById('scheduleTypeFilter').addEventListener('change', function () {
                const selectedType = this.value.toLowerCase();
                const rows = document.querySelectorAll('#approvedschedule_table tr');

                rows.forEach(row => {
                    const type = row.getAttribute('data-type').toLowerCase();
                    if (selectedType === 'all' || type === selectedType) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Fetch and render attendance data
            document.querySelectorAll('.view-players').forEach(button => {
                button.addEventListener('click', function () {
                    const scheduleId = this.dataset.id;
                    fetch(`/schedule/${scheduleId}/players`)
                        .then(response => response.json())
                        .then(data => {
                            renderAttendanceTable(data);

                            // Add event listener for the dropdown
                            document.getElementById('attendanceFilter').addEventListener('change', function () {
                                const filter = this.value;
                                if (filter === 'All') {
                                    renderAttendanceTable(data);
                                } else {
                                    const filteredData = data.filter(player => player.attendance === filter);
                                    renderAttendanceTable(filteredData);
                                }
                            });

                            new bootstrap.Modal(document.getElementById('playerAttendanceModal')).show();
                        })
                        .catch(error => console.error(error));
                });
            });

            function renderAttendanceTable(data) {
                let content = '<table class="table table-striped table-hover table-bordered">';
                content += '<thead class="table-light"><tr><th>User ID</th><th>User Name</th><th>Attendance</th></tr></thead><tbody>';
                data.forEach(player => {
                    content += `<tr>
                        <td>${player.user_id || 'N/A'}</td>
                        <td>${player.user_name || 'N/A'}</td>
                        <td>${player.attendance || 'Pending'}</td>
                    </tr>`;
                });
                content += '</tbody></table>';
                document.getElementById('player-attendance-content').innerHTML = content;
            }
        });
    </script>
@endsection
