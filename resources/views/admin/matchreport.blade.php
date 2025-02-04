@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div id="kt_content_container" class="container-xxl">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Match Report</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Match Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Group</th>
                                <th>Description</th>
                                <th>Venue</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="match_table">
                            @foreach($matches as $match)
                                <tr>
                                    <td>{{ ($matches->currentPage() - 1) * $matches->perPage() + $loop->iteration }}</td>
                                    <td>{{ $match->name }}</td>
                                    <td>{{ $match->date ? \Carbon\Carbon::parse($match->date)->format('d-m-Y') : 'N/A' }}</td>
                                    <td>{{ $match->match_time ?? 'N/A' }}</td>
                                    <td>{{ $match->group_name ?? 'N/A' }}</td>
                                    <td>{{ $match->description ?? 'N/A' }}</td>
                                    <td>{{ $match->venue ?? 'N/A' }}</td>
                                    <td>
                                        @if ($match->status === 'Approved')
                                            <span class="badge badge-light-success">Completed</span>
                                        @elseif ($match->status === 'Cancelled')
                                            <span class="badge badge-light-danger">Cancelled</span>
                                        @elseif ($match->status === 'Rescheduled')
                                            <span class="badge badge-light-warning">Rescheduled</span>
                                        @else
                                            <span class="badge badge-light-primary">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.viewmatch', $match->id) }}" class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $matches->firstItem() }} to {{ $matches->lastItem() }} of {{ $matches->total() }} results
                        </div>
                        <div>
                            {{ $matches->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
