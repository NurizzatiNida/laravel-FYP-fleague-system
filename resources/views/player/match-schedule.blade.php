@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Match Schedule</h1>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Calendar-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card card-xl-stretch mb-5 mb-xl-8">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder fs-3 mb-1">Embedded Match Schedule</span>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div id="calendar"></div> <!-- Calendar container -->
                    </div>
                </div>
            </div>
        </div>
        <!--end::Calendar--> 
    </div>

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/main.min.css" rel="stylesheet">

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.js"></script>

    <!-- Calendar Script -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar'); // Ensure the "calendar" ID exists in HTML
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth', // Default view
            headerToolbar: {
                left: 'prev,next today',  // Navigation controls
                center: 'title',          // Title in the center
                right: 'dayGridMonth,timeGridWeek,timeGridDay' // View options
            },
            events: function(fetchInfo, successCallback, failureCallback) {
                fetch("{{ route('player.match.schedules') }}") // Correct route for JSON events
                    .then(response => response.json())
                    .then(data => {
                        console.log("Fetched Events:", data); // Debugging log
                        successCallback(data); // Load events into FullCalendar
                    })
                    .catch(error => {
                        console.error("Error fetching events:", error);
                        failureCallback(error);
                    });
            },
            eventColor: '#FF5733', // Optional: Set event color
            eventClick: function(info) {
                // Display event details, including description
                alert(
                    'Event: ' + info.event.title + '\n' +
                    'Date: ' + info.event.start.toISOString().split('T')[0] + '\n' +
                    'Time: ' + info.event.start.toISOString().split('T')[1] + '\n' +
                    'Group: ' + info.event.extendedProps.group + '\n' +
                    'Description: ' + info.event.extendedProps.description + '\n' +
                    'Status: ' + info.event.extendedProps.status
                );
            }
        });

        calendar.render(); // Render the calendar
    });

    </script>
@endsection
