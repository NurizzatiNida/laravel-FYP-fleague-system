@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Match Details</h3>
                <div class="card-toolbar">
                    <a href="{{ route('admin.matchreport') }}" class="btn btn-sm btn-primary">Back to Match Report</a>
                    <a href="{{ route('admin.generateMatchReport', $match->id) }}" class="btn btn-sm btn-primary">Generate Report</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Match ID:</th> 
                        <td>{{ $match->id }}</td>
                    </tr>
                    <tr>
                        <th>Match Name:</th>
                        <td>{{ $match->name }}</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ $match->date ? \Carbon\Carbon::parse($match->date)->format('Y-m-d') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Time:</th>
                        <td>{{ $match->match_time ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Group:</th>
                        <td>{{ $match->group_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{{ $match->description ?? 'Not Updated Yet' }}</td>
                    </tr>
                    <tr>
                        <th>Venue:</th>
                        <td>{{ $match->venue }}</td>
                    </tr>
                    <tr>
                        <th>Images:</th>
                        <td>
                            @if (!empty($match->images))
                                <div class="d-flex flex-wrap">
                                    @foreach($match->images as $image)
                                        <a href="{{ $image }}" target="_blank" class="m-2">
                                            <img src="{{ $image }}" alt="Match Image" style="max-width: 100px; max-height: 100px;" class="rounded border">
                                        </a>
                                    @endforeach
                                </div> 
                            @else
                                <p><strong>Images:</strong> No images uploaded.</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>{{ ucfirst($match->status) }}</td>
                    </tr>
                    <tr>
                        <th>Remarks:</th>
                        <td>{{ $training->Remark ?? 'Not Updated Yet' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Player Attendance Table -->
        <div class="card mt-5">
            <div class="card-header">
                <h3 class="card-title">Player Attendance</h3>
            </div>
            <div class="card-body">
            <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Player ID</th>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Group ID</th>
                            <th>Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendanceData as $data)
                        <tr>
                            <td>{{ $data['player_id'] }}</td>
                            <td>{{ $data['user_id'] }}</td>
                            <td>{{ $data['name'] }}</td>
                            <td>{{ $data['group_id'] }}</td>
                            <td>
                                @if ($data['attendance'] === 'Present')
                                    <span class="text-success">Present</span>
                                @elseif ($data['attendance'] === 'Absent')
                                    <span class="text-danger">Absent</span>
                                @else
                                    <span class="text-warning">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No attendance records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
