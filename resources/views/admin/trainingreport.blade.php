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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Training List
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Schedule</small>
                        <!--end::Description-->
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <!--end::Separator-->
                        <!--begin::Description-->
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">Training List</small>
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
                    <div class="col-xl-12">
                        <div class="card card-xl-stretch mb-5 mb-xl-8">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bolder fs-3 mb-1">Training Report</span>
                                </h3>

                            </div>
                            <div class="card-body py-3">
                                <div class="table-responsive">
                                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                        <thead>
                                            <tr class="fw-bolder text-muted">
                                                <th>No</th>
                                                <th>Training Name</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Group</th>
                                                <th>Venue</th> 
                                                <th class="min-w-100px">Status</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="training_table">
                                            @foreach($trainings as $training)
                                                <tr>
                                                    <td>{{ ($trainings->currentPage() - 1) * $trainings->perPage() + $loop->iteration }}</td>
                                                    <td>{{ $training->name }}</td>
                                                    <td>{{ $training->date ? \Carbon\Carbon::parse($training->date)->format('d-m-Y') : 'N/A' }}</td>
                                                    <td>{{ $training->training_time ?? 'N/A' }}</td>

                                                    <td>{{ $training->group_name ?? 'N/A' }}</td>
                                                    <td>{{ $training->venue ?? 'N/A' }}</td>
                                                    <td> 
                                                        @if ($training->status === 'Approved')
                                                            <span class="badge badge-light-success">Completed</span>
                                                        @elseif ($training->status === 'Cancelled')
                                                            <span class="badge badge-light-danger">Cancelled</span>
                                                        @elseif ($training->status === 'Rescheduled')
                                                            <span class="badge badge-light-warning">Rescheduled</span>
                                                        @else
                                                            <span class="badge badge-light-primary">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('admin.viewtraining', $training->id) }}" class="btn btn-sm btn-primary">View</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                 <!-- Pagination -->
                                 <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="text-muted">
                                        Showing {{ $trainings->firstItem() }} to {{ $trainings->lastItem() }} of {{ $trainings->total() }} results
                                    </div>
                                    <div>
                                        {{ $trainings->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
 
                            </div>
                            <!--end::Body-->
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        function fetch_data(query = '', page = 1) {
            $.ajax({
                url: "{{ route('admin.searchTrainingReportList') }}",
                method: 'GET',
                data: {
                    query: query,
                    page: page
                },
                dataType: 'json',
                success: function(data) {
                    $('#training_table').html(data.table_data);
                    $('.pagination').html(data.pagination);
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
