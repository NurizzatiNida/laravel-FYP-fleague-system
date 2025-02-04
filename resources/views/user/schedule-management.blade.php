@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Coach Schedule Management</h1>
            </div>
        </div>
    </div>

    <!-- Calendar Section -->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title fw-bolder fs-3 mb-1">Manage Player Schedules</h3>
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
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            editable: true, // Enable drag-and-drop
            events: "{{ route('schedules') }}", // Fetch all schedules

            

            // Handle event click to show details in a modal
            eventClick: function (info) {
                // Format the date to d/m/y
                var eventDate = new Date(info.event.start);
                var formattedDate = eventDate.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true,
                });

                var details = `
                    <p><strong>Title:</strong> ${info.event.title}</p>
                    <p><strong>Date:</strong> ${formattedDate}</p>
                    <p><strong>Group:</strong> ${info.event.extendedProps.group}</p>
                    <p><strong>Description:</strong> ${info.event.extendedProps.description}</p>
                    <p><strong>Status:</strong> ${info.event.extendedProps.status}</p>
                `;
                document.getElementById('modal-body').innerHTML = details;
                var modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
                modal.show();
            },


            // Handle drag-and-drop event updates
            eventDrop: function (info) {
                fetch("{{ route('schedules.update') }}", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: info.event.id,
                        start: info.event.start.toISOString(),
                        type: info.event.extendedProps.type
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Schedule updated successfully!');
                    } else {
                        alert('Error: ' + data.message);
                        info.revert(); // Revert the event if update fails
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    info.revert(); // Revert on error
                });
            },

            eventColor: '#5bc0de', // Default event color
        });

        calendar.render();
    });
</script>
@endsection
