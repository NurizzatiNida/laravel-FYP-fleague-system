@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Player
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">Player List</small>
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">All Player</small>
                </h1>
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
                                        @forelse ($players as $index => $player)
                                            <tr>
                                            <td class="text-center">{{ ($players->currentPage() - 1) * $players->perPage() + $index + 1 }}</td>
                                                <td class="text-center">{{ $player->id }}</td>
                                                <td class="text-left">{{ $player->player_name }}</td>
                                                <td>{{ $player->group_name ?? 'N/A' }}</td> <!-- Display group name -->
                                                <td class="text-left">{{ \Carbon\Carbon::parse($player->created_at)->format('d-m-Y H:i:s') }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.viewplayer', $player->id) }}" class="btn btn-sm btn-primary">View</a>
                                                </td>
 
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No players found</td>
                                            </tr>
                                        @endforelse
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
<script>
    function fetch_data(query = '', page = 1) {
        $.ajax({
            url: "{{ route('admin.searchplayerlist') }}",
            method: 'GET',
            data: { query: query, page: page },
            dataType: 'json',
            success: function(data) {
                $('#schedule_table').html(data.table_data);
                $('#pagination').html(data.pagination);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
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
