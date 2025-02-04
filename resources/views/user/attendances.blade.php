@extends('layouts.master')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Attendance Management
                    <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    <small class="text-muted fs-7 fw-bold my-1 ms-1">{{ ucfirst($type) }} Details</small>
                </h1>
            </div>
        </div>
    </div>

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">Attendance for {{ $name }}</span>
                    </h3>
                </div>
                <div class="card-body py-3">
                    <div class="table-responsive table-bordered table-striped">
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif
                        <form action="{{ route('attendance.save') }}" method="POST" id="attendanceForm">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}">
                            <input type="hidden" name="name" value="{{ $name }}">
                            @if(isset($training_id))
                                <input type="hidden" name="training_id" value="{{ $training_id }}">
                            @endif
                            @if(isset($match_id))
                                <input type="hidden" name="match_id" value="{{ $match_id }}">
                            @endif

                            <table class="table table-bordered table-striped align-middle">
                                <thead>
                                    <tr class="fw-bolder text-center">
                                        <th>Player</th>
                                        <th>Group</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($players as $player)
                                    <tr>
                                        <td class="text-center">{{ $player->user->name }}</td>
                                        <td class="text-center">{{ $player->group->name }}</td>
                                        <td class="text-center">
                                            <input 
                                                type="radio"  
                                                name="attendances[{{ $player->id }}]" 
                                                value="Present" 
                                                {{ optional($player->attendances->first())->attendance === 'Present' ? 'checked' : '' }} 
                                                {{ isset($editMode) && $editMode ? '' : 'disabled' }}>
                                        </td>
                                        <td class="text-center">
                                            <input 
                                                type="radio" 
                                                name="attendances[{{ $player->id }}]" 
                                                value="Absent" 
                                                {{ optional($player->attendances->first())->attendance === 'Absent' ? 'checked' : '' }} 
                                                {{ isset($editMode) && $editMode ? '' : 'disabled' }}>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-end mt-4">
                                @if(isset($editMode) && $editMode)
                                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled>Attendance Submitted</button>
                                    <a href="{{ route('attendance.edit', ['type' => $type, 'name' => $name]) }}" class="btn btn-warning">Edit Attendance</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
