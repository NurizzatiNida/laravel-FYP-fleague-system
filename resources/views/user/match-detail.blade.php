@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Match Schedule
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Match List</small>
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Match Details</small>
                    </h1>
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div> 
        <!--end::Toolbar-->
        
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="row gy-5 g-xl-12">
                    <div class="col-xl-12">
                        <div class="card card-xl-stretch mb-5 mb-xl-8">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bolder fs-3 mb-1">Match Details</span>
                                </h3>
                            </div>
                            <div class="card-body py-3">
                                <div class="table-responsive table-bordered table-striped">
                                    <table class="table table-bordered table-striped align-middle">
                                        <tr class="fw-bolder">
                                            <th class="text-muted">Match ID</th>
                                            <td>: {{ $match->id ?? '-' }}</td>
                                            <th class="text-muted">Match Name</th>
                                            <td>: {{ $match->name }}</td>
                                        </tr>
                                        <tr class="fw-bolder">
                                            <th class="text-muted">Date</th>
                                            <td>: {{ $match->date ? \Carbon\Carbon::parse($match->date)->format('d-m-Y') : '-' }}</td>
                                            <th class="text-muted">Time</th>
                                            <td>: {{ $match->time->time ?? 'Not Scheduled' }}</td>
                                        </tr>
                                        <tr class="fw-bolder">
                                            <th class="text-muted">Group</th>
                                            <td>: {{ $match->group->name ?? 'N/A' }}</td>
                                            <th class="text-muted">Match Desc.</th>
                                            <td>: {{ $match->description }}</td>
                                        </tr>
                                        <tr class="fw-bolder ">
                                        <th class="min-w-25% text-muted">Remarks</th>
                                        @if ($match->Remark == '')
                                            <td class="min-w-25%" colspan="3">: Not Updated Yet</td>
                                        @else
                                            <td class="min-w-25%" colspan="3">: {{ $match->Remark }}</td>
                                        @endif
                                    </tr>
                                    <tr class="fw-bolder">
                                        <th class="text-muted">Status</th>
                                        <td colspan="3">:
                                            @if ($match->status == 'Pending')
                                                <span class="text-danger">Schedule Pending.</span>
                                            @elseif ($match->status == 'Approved')
                                                <span class="text-success">Schedule Completed.</span>
                                            @elseif ($match->status == 'Cancelled')
                                                <span class="text-warning">Schedule Cancelled.</span>
                                            @else
                                                <span class="text-muted">Status Pending.</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted">Attendance Status</th>
                                        <td colspan="3">:
                                            @if (\App\Models\Attendance::where('match_id', $match->id)->exists())
                                                <span class="text-success">Attendance already mark for this match.</span>
                                            @else
                                                <span class="text-danger">Attendance not yet mark.</span>
                                            @endif
                                        </td>
                                    </tr> 


                                        <tr>
                                            <th class="text-muted">Match Result</th>
                                            <td colspan="3">
                                                @if ($match->result)
                                                    <span class="match-result-display">{{ $match->result }}</span>
                                                @else
                                                    <span class="text-warning">Result not yet updated.</span>
                                                @endif
                                            </td>
                                        </tr>

                                        <th class="text-muted">Images</th>
                                            <td colspan="3">
                                                @if ($match->image && is_array(json_decode($match->image, true)))
                                                    @foreach (json_decode($match->image, true) as $image)
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal{{ basename($image) }}">
                                                            <img src="{{ url('match_images/' . basename($image)) }}" alt="Match Image" style="max-width: 150px;">
                                                        </a>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="imageModal{{ basename($image) }}" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-body text-center">
                                                                        <img src="{{ url('match_images/' . basename($image)) }}" alt="Match Image" class="img-fluid">
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span>No Images Uploaded.</span>
                                                @endif
                                            </td>




                                    </table>

                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal">Update</button>
                                    <button id="deleteMatchButton" data-id="{{ $match->id }}" class="btn btn-danger">Delete</button>


                                    @if (!$match->result)
                                    <button class="btn btn-success update-result-btn" data-bs-toggle="modal" data-bs-target="#updateResultModal">
                                        Update Result
                                    </button>
                                    @endif

                                    @include('user.match-modal') <!-- Include modal for status update -->

                                    <a href="{{ route('attendance.page', ['type' => 'match', 'name' => $match->name]) }}" class="btn btn-primary">Mark Attendance</a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
        <!--end::Post-->
    </div>

    <!-- Include necessary JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
    // Attach submit event to the update form
    $('#updateMatchForm').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize(); 
        const id = $('input[name="id"]').val();

        $.ajax({
            url: `/matches/${id}/update`,
            method: 'PUT',
            data: formData,
            success: function (response) {
                if (response.success) {
                    $('#match-name').text(`: ${$('input[name="name"]').val()}`);
                    $('#match-date').text(`: ${$('input[name="date"]').val()}`);
                    $('#match-time').text(`: ${$('select[name="time_id"] option:selected').text()}`);
                    $('#match-venue').text(`: ${$('input[name="venue"]').val()}`);
                    $('#match-description').text(`: ${$('textarea[name="description"]').val() || 'Not Updated Yet'}`);
                    alert(response.message);
                    window.location.href = '/match-list';
                } else {
                    alert(response.message || 'Failed to update match. Please try again.');
                }
            },
            error: function (error) {
                console.error('Error:', error);
                alert(error.responseJSON?.message || 'An error occurred while updating the match.');
            },
        });
    });

    // Delete match functionality
    $('#deleteMatchButton').on('click', function () {
        if (confirm('Are you sure you want to delete this match?')) {
            const matchId = $(this).data('id'); 

            $.ajax({
                url: `/matches/${matchId}`,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.href = '/deletedSchedules';
                    } else {
                        alert(response.message || 'Failed to delete match.');
                    }
                },
                error: function (error) {
                    console.error('Error:', error);
                    alert(error.responseJSON?.message || 'Error deleting match.');
                }
            });
        }
    });

    
 
// Update Match Result
        document.getElementById('saveResultButton').addEventListener('click', function () {
            const matchId = '{{ $match->id }}'; // Current match ID 
            const teamA = document.getElementById('teamA').value; // Team A is your group
            const teamAScore = document.getElementById('teamAScore').value;
            const teamB = document.getElementById('teamB').value;
            const teamBScore = document.getElementById('teamBScore').value;

            // Validate fields
            if (!teamAScore || !teamB || !teamBScore) {
                alert("Please fill in all required fields.");
                return;
            }

            // Create the match result string
            const result = `${teamA} (${teamAScore}) vs ${teamB} (${teamBScore})`;

            // Send the result to the server
            fetch(`/matches/${matchId}/update-result`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ result }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);

                        // Update match details dynamically
                        document.querySelector('.match-result-display').textContent = result;

                        // Hide the modal
                        $('#updateResultModal').modal('hide');
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
        });

    //save attendance
        document.getElementById('saveAttendanceButton').addEventListener('click', function () {
        const scheduleId = this.dataset.id; // Schedule ID
        const type = this.dataset.type; // "training" or "match"

        const attendanceData = {};
        document.querySelectorAll('input[name^="attendances"]').forEach((input) => {
            if (input.checked) {
                attendanceData[input.name.replace('attendances[', '').replace(']', '')] = input.value;
            }
        });

        fetch('/attendance/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify({
                schedule_id: scheduleId,
                type: type,
                attendances: attendanceData,
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    alert(data.message);
                    // Reload the page or dynamically update attendance status
                    location.reload();
                } else {
                    alert('Failed to save attendance: ' + data.message);
                }
            })
            .catch((error) => {
                console.error('Error saving attendance:', error);
                alert('An error occurred. Please try again.');
            });
    });

        document.querySelectorAll('a[data-bs-toggle="modal"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const modalId = link.getAttribute('data-bs-target');
            const modal = document.querySelector(modalId);
            const modalImg = modal.querySelector('img');
            modalImg.src = link.querySelector('img').src;
        });
    });


    </script>
@endsection
