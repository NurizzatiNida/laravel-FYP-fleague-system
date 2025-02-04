@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Player Details</h3>
                <div class="card-toolbar">
                    <a href="{{ route('admin.playerlist') }}" class="btn btn-sm btn-primary">
                        Back to Player List
                    </a><br>

                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Player ID:</th>
                        <td>{{ $player->id }}</td>
                    </tr> 
                    <tr>
                        <th>Name:</th>
                        <td>{{ $player->name }}</td> 
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $player->email }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $player->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Gender:</th>
                        <td>{{ $player->gender ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone Number:</th>
                        <td>{{ $player->phoneno ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Date of Birth:</th>
                        <td>{{ $player->dob ? \Carbon\Carbon::parse($player->dob)->format('Y-m-d') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Group:</th>
                        <td>{{ $player->group_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>{{ \Carbon\Carbon::parse($player->created_at)->format('Y-m-d H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
