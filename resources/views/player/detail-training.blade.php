@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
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
                                    <tr>
                                        <th class="text-muted">Training ID</th>
                                        <td>{{ $training->id ?? '-' }}</td>
                                        <th class="text-muted">Training Name</th>
                                        <td>{{ $training->name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Date</th>
                                        <td>{{ $training->date ? \Carbon\Carbon::parse($training->date)->format('d-m-Y') : '-' }}</td>
                                        <th class="text-muted">Time</th>
                                        <td>{{ $training->time->time ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Group</th>
                                        <td>{{ $training->group->name ?? 'N/A' }}</td>
                                        <th class="text-muted">Venue</th>
                                        <td>{{ $training->venue }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Remarks</th>
                                        <td colspan="3">{{ $training->remarks ?? 'Not Updated Yet' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Status</th>
                                        <td>
                                            @if ($training->status == 'Pending') Pending @endif
                                            @if ($training->status == 'Approved') Completed @endif
                                            @if ($training->status == 'Cancelled') Cancelled @endif
                                        </td>
                                    </tr>
                                </table>


                                @include('player.modal-training')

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
    $('#trainingAttendanceForm').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        console.log('Submitting:', formData); // Debugging

        $.ajax({
            url: `/attendance/update/${$('#training_id').val()}`, // Ensure `training_id` matches
            method: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                    alert(response.message);
                    location.reload();
                } else {
                    alert(response.message || 'An error occurred.');
                }
            },
            error: function (xhr) {
                console.error('Error:', xhr.responseText);
                alert('Failed to update attendance.');
            }
        });
    });


</script>
@endsection
