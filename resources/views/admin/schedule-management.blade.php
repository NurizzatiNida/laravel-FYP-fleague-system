@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Admin Schedule Management</h1>
            </div>
        </div>
    </div>

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title fw-bolder fs-3 mb-1">View All Schedules</h3>
                </div>
                <div class="card-body"> 
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventDetailsModalLabel">Schedule Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Event details will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        editable: false, // Disable drag-and-drop
        events: "{{ route('admin.schedules') }}", // Fetch schedules from backend

        // Event click handler
        eventClick: function (info) {
            // Display base details in modal
            var details = `
                <p><strong>Title:</strong> ${info.event.title}</p>
                <p><strong>Date:</strong> ${info.event.start.toLocaleString()}</p>
                <p><strong>Group:</strong> ${info.event.extendedProps.group}</p>
                <p><strong>Description:</strong> ${info.event.extendedProps.description || 'Not provided'}</p>
                <p><strong>Status:</strong> ${info.event.extendedProps.status}</p>
            `;

            // Add image display for training or match
            if (info.event.extendedProps.images && info.event.extendedProps.images.length > 0) {
                details += `<p><strong>Images:</strong></p><div class="d-flex flex-wrap">`;
                info.event.extendedProps.images.forEach(image => {
                    details += `
                        <a href="${image}" target="_blank" class="m-2">
                            <img src="${image}" alt="Schedule Image" style="max-width: 100px; max-height: 100px;" class="rounded border">
                        </a>
                    `;
                });
                details += `</div>`;
            } else {
                details += `<p><strong>Images:</strong> No images uploaded.</p>`;
            }


            // Fetch attendance based on schedule ID
            fetch(`/api/schedule-attendance/${info.event.id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        // Generate attendance table
                        let table = `
                            <p><strong>Player Attendance:</strong></p> 
                           <table class="table table-striped table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th><strong>Player Name</strong></th>
                                        <th><strong>Attendance</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${data.map(record => `
                                        <tr>
                                            <td>${record.player_name}</td>
                                            <td>${record.attendance}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        `;

                        details += table;
                    } else {
                        details += `
                            <h5>Player Attendance:</h5>
                            <p>No attendance data available.</p>
                        `;
                    }

                    // Update modal content
                    document.getElementById('modal-body').innerHTML = details;

                    // Show modal
                    var modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error fetching attendance:', error);
                    details += `
                        <h5>Player Attendance:</h5>
                        <p>Error fetching attendance data. Please try again later.</p>
                    `;
                    document.getElementById('modal-body').innerHTML = details;
                    var modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
                    modal.show();
                });
        },
    });

    calendar.render();
});


</script>


@endsection
