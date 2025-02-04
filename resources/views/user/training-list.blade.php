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
                </h1>
            </div>
            <div class="d-flex align-items-center py-1">
                <a href="{{ route('training.create') }}" class="btn btn-sm btn-primary">Create</a>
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
                        <div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bolder fs-3 mb-1">Training List</span>
                            </h3>
                            <!-- Add Group Filter Dropdown -->
                            <div class="d-flex align-items-center">
                                <select id="groupFilter" class="form-select form-select-sm">
                                    <option value="">All Groups</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                                        <tr>
                                            <td colspan="8" class="text-center">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end" id="pagination"></div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script>
    function fetch_data(query = '', group_id = '', page = 1) {
        $.ajax({
            url: "{{ route('traininglist.search') }}", // Update route name accordingly
            method: 'GET',
            data: { query: query, group_id: group_id, page: page }, // Pass query, group_id, and page
            success: function (data) {
                let tableData = '';
                let rowCount = (data.current_page - 1) * data.per_page + 1;

                if (data.data.length > 0) {
                    $.each(data.data, function (index, training) {
                        tableData += `
                            <tr>
                                <td>${rowCount++}</td>
                                <td>${training.name}</td>
                                <td>${training.date ? new Date(training.date).toLocaleDateString('en-GB') : 'N/A'}</td>
                                <td>${training.time?.time || 'N/A'}</td>
                                <td>${training.group?.name || 'N/A'}</td>
                                <td>${training.venue || 'N/A'}</td>
                                <td>
                                    ${training.status === 'Approved' ? `<span class="badge badge-light-success">Completed</span>` : 
                                    training.status === 'Cancelled' ? `<span class="badge badge-light-danger">Cancelled</span>` :
                                    `<span class="badge badge-light-primary">Pending</span>`}
                                </td>
                                <td class="text-end">
                                    <a href="/training/${training.id}/edit" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>`;
                    });
                } else {
                    tableData = `<tr><td colspan="8" class="text-center">No Training Schedules Found</td></tr>`;
                }

                $('#training_table').html(tableData);
                $('#pagination').html(data.pagination || '');
            },
        });
    }

    $(document).ready(function () {
        fetch_data();

        // Search functionality
        $('#search').on('keyup', function () {
            const query = $(this).val();
            const group_id = $('#groupFilter').val();
            fetch_data(query, group_id);
        });

        // Group filter functionality
        $('#groupFilter').on('change', function () {
            const group_id = $(this).val();
            const query = $('#search').val();
            fetch_data(query, group_id);
        });

        // Pagination functionality
        $(document).on('click', '.pagination a', function (event) {
            event.preventDefault();
            const query = $('#search').val();
            const group_id = $('#groupFilter').val();
            const page = $(this).attr('href').split('page=')[1];
            fetch_data(query, group_id, page);
        });
    });
</script>
@endsection
