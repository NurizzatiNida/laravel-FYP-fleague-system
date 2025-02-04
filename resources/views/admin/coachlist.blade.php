@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Coach List</h3>
                <div class="card-toolbar">
                    <!-- Create Coach Button -->
                    <a href="{{ route('admin.createcoach') }}" class="btn btn-sm btn-success">
                        Create New Coach
                    </a><br><br>
                </div>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="text-center">No</th>
                                <th class="text-center">Coach ID</th>
                                <th class="text-left">Coach Name</th>
                                <th class="text-left">Created At</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="schedule_table">
                            @forelse ($coaches as $index => $coach)
                                <tr>
                                    <td class="text-center">{{ ($coaches->currentPage() - 1) * $coaches->perPage() + $index + 1 }}</td>
                                    <td class="text-center">{{ $coach->id }}</td>
                                    <td class="text-left">{{ $coach->name }}</td>                                                
                                    <td class="text-left">{{ \Carbon\Carbon::parse($coach->created_at)->format('d-m-Y H:i:s') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.viewcoach', $coach->id) }}" class="btn btn-sm btn-primary">View</a>
                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.deletecoach', $coach->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this coach?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No coaches found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3" id="pagination">
                    {{ $coaches->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fetch_data(query = '', page = 1) {
        $.ajax({
            url: "{{ route('admin.searchcoachlist') }}", // Update route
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

        // Search for coaches when typing in the search bar
        $(document).on('keyup', '#search', function() {
            var query = $(this).val();
            fetch_data(query);
        });

        // Handle pagination
        $(document).on('click', '.pagination a', function(event) {
            event.preventDefault();
            var query = $('#search').val();
            var page = $(this).attr('href').split('page=')[1];
            fetch_data(query, page);
        });
    });
</script>
@endsection
