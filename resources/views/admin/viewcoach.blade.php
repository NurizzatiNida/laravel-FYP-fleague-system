@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Coach Details</h3>
                <div class="card-toolbar d-flex justify-content-between align-items-center">
                    <!-- Back to Coach List Button -->
                    <a href="{{ route('admin.coachlist') }}" class="btn btn-sm btn-primary">
                        Back to Coach List
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.deletecoach', ['id' => $coach->id]) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this coach?')">
                            Delete Coach
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Coach Name:</th>
                        <td>{{ $coach->user->name ?? 'Not Provided' }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $coach->user->email ?? 'Not Provided' }}</td>
                    </tr>
                    <tr>
                        <th>Phone Number:</th>
                        <td>{{ $coach->user->phoneno ?? 'Not Provided' }}</td>
                    </tr>
                    <tr>
                        <th>Date of Birth:</th>
                        <td>{{ $coach->user->dob ?? 'Not Provided' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $coach->user->address ?? 'Not Provided' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
