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
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">Player Details</small>
                </h1>
            </div>
        </div>
    </div>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Player Details</h3>
                <div class="card-toolbar">
                    <a href="{{ route('user.player-list') }}" class="btn btn-sm btn-primary">
                        Back to Player List
                    </a><br>
                    <!-- Delete Button -->
                        <form action="{{ route('user.delete-player', $player->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this player?')">
                            Delete Player
                        </button>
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
                            <td>{{ $player->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $player->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td>{{ $player->address ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Gender:</th>
                            <td>{{ ucfirst($player->gender) ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Phone Number:</th>
                            <td>{{ $player->phone_number ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Date of Birth:</th>
                            <td>{{ $player->dob ? \Carbon\Carbon::parse($player->dob)->format('d-m-Y') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Group:</th>
                            <td>{{ $player->group->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ \Carbon\Carbon::parse($player->created_at)->format('d-m-Y H:i:s') }}</td>
                        </tr>
                    </table>
            </div>
        </div>
    </div>
</div>
@endsection
