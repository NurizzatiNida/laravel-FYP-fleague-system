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
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Training Schedule
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">Training List</small>
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">Training Details</small>
                </h1>
            </div>
        </div>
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
                                <span class="card-label fw-bolder fs-3 mb-1">Training Details</span>
                            </h3>
                        </div>
                        <div class="card-body py-3">
                            <div class="table-responsive table-bordered table-striped">
                                <table class="table table-bordered table-striped align-middle">
                                    <tr class="fw-bolder">
                                        <th class="text-muted">Training ID</th>
                                        <td>: {{ $training->id ?? '-' }}</td>
                                        <th class="text-muted">Training Name</th>
                                        <td>: {{ $training->name }}</td>
                                    </tr>
                                    <tr class="fw-bolder">
                                        <th class="text-muted">Date</th>
                                        <td>: {{ $training->date ? \Carbon\Carbon::parse($training->date)->format('d-m-Y') : '-' }}</td>
                                        <th class="text-muted">Time</th>
                                        <td>: {{ $training->time->time ?? 'Not Scheduled' }}</td>
                                    </tr>
                                    <tr class="fw-bolder">
                                        <th class="text-muted">Group</th>
                                        <td>: {{ $training->group->name ?? 'N/A' }}</td>
                                        <th class="text-muted">Venue</th>
                                        <td>: {{ $training->venue }}</td>
                                    </tr>
                                    <tr class="fw-bolder ">
                                        <th class="min-w-25% text-muted">Remarks</th>
                                        @if ($training->Remark == '')
                                            <td class="min-w-25%" colspan="3">: Not Updated Yet</td>
                                        @else
                                            <td class="min-w-25%" colspan="3">: {{ $training->Remark }}</td>
                                        @endif
                                    </tr>
                                    <tr class="fw-bolder">
                                        <th class="text-muted">Status</th>
                                        <td colspan="3">:
                                            @if ($training->status == 'Pending')
                                                <span class="text-danger">Schedule Pending.</span>
                                            @elseif ($training->status == 'Approved')
                                                <span class="text-success">Schedule Completed.</span>
                                            @elseif ($training->status == 'Cancelled')
                                                <span class="text-warning">Schedule Cancelled.</span>
                                            @else
                                                <span class="text-muted">Status Pending.</span>
                                            @endif
                                        </td>
                                    </tr>


                             <!-- Check if attendance is already set -->
                             <tr>
                                <th class="text-muted">Attendance Status</th>
                                <td colspan="3">:
                                    @if (\App\Models\Attendance::where('training_id', $training->id)->exists())
                                        <span class="text-success">Attendance already mark for this training.</span>
                                    @else
                                        <span class="text-danger">Attendance not yet mark.</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th class="text-muted">Images</th>
                                <td colspan="3">
                                @if ($training->image)
                                    @foreach (json_decode($training->image, true) as $image)
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal{{ basename($image) }}">
                                            <img src="{{ url('training_images/' . basename($image)) }}" alt="Training Image" style="max-width: 150px;">
                                        </a>

                                        <!-- Modal -->
                                        <div class="modal fade" id="imageModal{{ basename($image) }}" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-body text-center">
                                                        <img src="{{ url('training_images/' . basename($image)) }}" alt="Training Image" class="img-fluid">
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
                            </tr>




                            </table> 


                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal">Update</button>
                                <button class="btn btn-danger" id="deleteTrainingButton" data-id="{{ $training->id }}">Delete</button>

                            

                                @include('user.training-modal') <!-- Include modal for status update -->

                                <a href="{{ route('attendance.page', ['type' => 'training', 'name' => $training->name]) }}" class="btn btn-primary">Mark Attendance</a>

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


<script>
$(document).ready(function () {
    // Attach submit event to the update form
    $('#updateTrainingForm').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        const id = $('input[name="id"]').val(); // Training ID

        $.ajax({  
            url: `/training/${id}/update`,
            method: 'PUT',
            data: formData,
            success: function (response) {
                if (response.success) {
                    $('#training-name').text(`: ${$('input[name="name"]').val()}`);
                    $('#training-date').text(`: ${$('input[name="date"]').val()}`);
                    $('#training-time').text(`: ${$('select[name="time_id"] option:selected').text()}`);
                    $('#training-venue').text(`: ${$('input[name="venue"]').val()}`);
                    $('#training-Remark').text(`: ${$('textarea[name="Remark"]').val()}`);
                    alert(response.message);
                    window.location.href = '/training-list';
                } else {
                    alert('Failed to update training. Please try again.');
                }
            },
            error: function (error) {
                console.error('Error:', error);
                alert('An error occurred while updating the training.');
            },
        });
    });

    // Attach click event to the delete button
    $('#deleteTrainingButton').on('click', function () {
        if (confirm('Are you sure you want to delete this training?')) {
            const trainingId = $(this).data('id');

            $.ajax({
                url: `/training/${trainingId}`,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.href = '/deletedSchedules';
                    } else {
                        alert('Failed to delete training.');
                    }
                },
                error: function (error) {
                    console.error('Error:', error);
                    alert('Error deleting training.');
                }
            });
        }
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


});
</script>

@endsection
