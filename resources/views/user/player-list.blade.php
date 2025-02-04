@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Player</h1>
            </div>
        </div>
    </div>
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="row gy-5 g-xl-12">
                <div class="col-xl-12">
                    <div class="card card-xl-stretch mb-5 mb-xl-8">
                        <div class="card-header border-0 pt-5 d-flex justify-content-between align-items-center">
                            <h3 class="card-title align-items-start flex-column"> 
                                <span class="card-label fw-bolder fs-3 mb-1">All Players</span>
                            </h3>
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
                                <table class="table table-striped table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                    <thead>
                                        <tr class="fw-bolder text-muted">
                                            <th class="text-center">No</th>
                                            <th class="text-center">Player ID</th>
                                            <th class="text-left">Player Name</th>
                                            <th class="text-left">Group</th>
                                            <th class="text-left">Created At</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="schedule_table">
                                        @include('partials.player_table', ['players' => $players])
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end mt-3" id="pagination">
                                {{ $players->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    function fetch_data(query = '', group_id = '', page = 1) {
        $.ajax({
            url: "{{ route('listPlayer.search') }}",
            method: 'GET',
            data: { query: query, group_id: group_id, page: page },
            success: function (data) {
                if (data.error) {
                    alert(data.error);
                } else {
                    $('#schedule_table').html(data.table_data); // Update table content
                    $('#pagination').html(data.pagination); // Update pagination
                }
            },
            error: function (xhr) {
                console.error('Error fetching data:', xhr.responseText);
                alert('An error occurred. Please check the logs.');
            }
        });
    }

    $('#groupFilter').on('change', function () {
        const group_id = $(this).val();
        fetch_data('', group_id); // Call fetch_data when filter changes
    });

    $(document).on('click', '.pagination a', function (event) {
        event.preventDefault();
        const page = $(this).attr('href').split('page=')[1];
        const group_id = $('#groupFilter').val();
        fetch_data('', group_id, page);
    });

    fetch_data(); // Load initial data
});

</script>
@endsection
