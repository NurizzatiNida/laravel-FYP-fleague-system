@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Player Attendance Management</h1>
            </div>
        </div>
    </div>

    <!-- Calendar Section -->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title fw-bolder fs-3 mb-1">Manage Your Attendance</h3>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Event Details -->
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
                <button type="button" class="btn btn-primary" id="submit-attendance" style="display: none;">Submit</button>
            </div>
        </div>
    </div>
</div>

<!-- FullCalendar CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        var selectedAttendance = null; // Track the selected attendance (Present or Absent)

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            editable: false, // Disable drag-and-drop for players
            events: "{{ route('player.fetch-schedules') }}", // Fetch schedules for players

            // Handle event click to show details in a modal
            eventClick: function (info) {
                let details = `
                    <p><strong>Schedule ID:</strong> ${info.event.id}</p>
                    <p><strong>Title:</strong> ${info.event.title}</p>
                    <p><strong>Date:</strong> ${info.event.start.toLocaleDateString()}</p>
                    <p><strong>Time:</strong> ${info.event.start.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</p>
                    <p><strong>Type:</strong> ${info.event.extendedProps.type}</p>
                    <p><strong>Group:</strong> ${info.event.extendedProps.group}</p>
                `;

                if (info.event.extendedProps.attendanceMarked) {
                    details += `<p class="text-success">Your attendance has already been marked as ${info.event.extendedProps.attendanceMarked}.</p>`;
                } else if (info.event.extendedProps.attendanceSet) {
                    details += `
                        <button class="btn btn-success select-attendance" data-attendance="Present">Present</button>
                        <button class="btn btn-danger select-attendance" data-attendance="Absent">Absent</button>
                    `;
                } else {
                    details += `<p class="text-danger">Attendance has not been set by the coach.</p>`;
                }

                document.getElementById('modal-body').innerHTML = details;

                if (!info.event.extendedProps.attendanceMarked && info.event.extendedProps.attendanceSet) {
                    document.querySelectorAll('.select-attendance').forEach(button => {
                        button.addEventListener('click', function () {
                            selectedAttendance = this.dataset.attendance;

                            document.querySelectorAll('.select-attendance').forEach(btn => btn.classList.remove('active'));
                            this.classList.add('active');

                            document.getElementById('submit-attendance').style.display = 'inline-block';
                        });
                    });

                    document.getElementById('submit-attendance').addEventListener('click', function () {
                        if (selectedAttendance) {
                            fetch("{{ route('player.mark-attendance') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                },
                                body: JSON.stringify({
                                    schedule_id: info.event.id,
                                    type: info.event.extendedProps.type,
                                    attendance: selectedAttendance
                                }),
                            })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert(data.message);

                                        document.getElementById('modal-body').innerHTML = `
                                            <p><strong>Schedule ID:</strong> ${info.event.id}</p>
                                            <p><strong>Title:</strong> ${info.event.title}</p>
                                            <p><strong>Date:</strong> ${info.event.start.toLocaleDateString()}</p>
                                            <p><strong>Time:</strong> ${info.event.start.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</p>
                                            <p><strong>Type:</strong> ${info.event.extendedProps.type}</p>
                                            <p><strong>Group:</strong> ${info.event.extendedProps.group}</p>
                                            <p class="text-success">Your attendance has been marked as ${selectedAttendance}.</p>
                                        `;

                                        info.event.setProp('extendedProps', {
                                            ...info.event.extendedProps,
                                            attendanceMarked: selectedAttendance
                                        });

                                        // Hide the buttons
                                        document.getElementById('submit-attendance').style.display = 'none';
                                    } else {
                                        alert('Error: ' + data.error);
                                    }
                                })
                                .catch(error => console.error('Error:', error));
                        } else {
                            alert('Please select an attendance option.');
                        }
                    });
                }

                var modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
                modal.show();
            },

            eventColor: '#5bc0de', // Default event color
        });

        calendar.render();
    });
</script>

@endsection
