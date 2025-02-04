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
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Match Schedule
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Match List</small>
                        <!--end::Description-->
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Match Details</small>
                        <!--end::Description-->
                    </h1>
                    <!--end::Title-->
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
                    <!--begin::Col-->
                    <div class="col-xl-12">
                        <!--begin::Tables Widget 9-->
                        <div class="card card-xl-stretch mb-5 mb-xl-8">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bolder fs-3 mb-1">Match Details</span>
                                </h3>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body py-3">
                                <!--begin::Table container-->
                                <div class="table-responsive table-bordered table-striped">
                                    <!--begin::Table-->
                                    <<table class="table table-bordered table-striped align-middle">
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
                                        <td>{{ $match->time->time ?? 'N/A' }}</td>
                                        </tr>

                                        <tr class="fw-bolder">
                                            <th class="text-muted">Group</th>
                                            <td>: {{ $match->group->name ?? 'N/A' }}</td>
                                            <th class="text-muted">Match Desc.</th>
                                            <td>: {{ $match->description }}</td>
                                        </tr>

                                        <tr class="fw-bolder ">
                                            <th class="min-w-25% text-muted">Remarks</th>
                                            @if ($match->remark == '')
                                                <td class="min-w-25%"colspan="3">: Not Updated Yet</td>
                                            @else
                                                <td class="min-w-25%" colspan="3">: {{ $match->Remark }}</td>
                                            @endif
                                        </tr>
                                        
                                        <tr class="fw-bolder ">
                                            <th class="text-muted">Status</th>
                                               
                                            <td class="min-w-25%">
                                                @if ($match->status == 'Pending')
                                                    : Schedule Pending
                                                @endif

                                                @if ($match->status == 'Approved')
                                                    : Schedule completed
                                                @endif
                                                
                                                @if ($match->status == 'Cancelled')
                                                    : Schedule cancelled
                                                @endif
                                     
                                            </td>
                                        </tr>
                                    </table>


                                    @include('player.modal-match') <!-- Include modal for status update -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Post-->
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        $(document).ready(function () {
            // Handle the form submission for updating match attendance
            $('#matchAttendanceForm').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('attendance.update.match') }}", // Adjust to your actual route
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        alert(response.message);
                        $('#updateMatchAttendanceModal').modal('hide');
                        location.reload();
                    },
                    error: function (error) {
                        console.error('Error:', error);
                        alert('Failed to update attendance. Please try again.');
                    }
                });
            });
        });
    </script>
@endsection