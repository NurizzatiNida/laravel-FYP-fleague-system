@php
    use Carbon\Carbon;
@endphp
@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!-- Welcome Message -->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
                        Welcome, {{ Auth::user()->name ?? 'Player' }}!
                    </h1>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!-- Begin::Schedules Section -->
                <div class="row g-5 g-xl-10">
                    <!-- Training and Match Schedules -->
                    <div class="col-xl-6">
                        <div class="card bgi-no-repeat card-xl-stretch mb-xl-10"
                            style="background-position: right top; background-size: 30% auto; background-image: url(metronic/assets/media/svg/shapes/abstract-4.svg)">
                            <div class="card-body">
                                <h3 class="card-title fs-4 fw-bolder text-dark">Upcoming Schedules</h3>

                                <!-- Training Schedules -->
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h3 class="card-title fs-4 fw-bolder text-dark">Training Schedules</h3>
                                            @if(isset($trainingSchedules) && $trainingSchedules->isNotEmpty())
                                                @foreach ($trainingSchedules as $training)
                                                    <div class="fw-bolder text-primary my-3">
                                                        {{ $training->name }}
                                                    </div>
                                                    <p class="text-dark-75 fw-bold fs-6 m-0">
                                                        Date: {{ Carbon::parse($training->date)->format('d F, Y') }}<br>
                                                        Time: {{ $training->time->time ?? 'N/A' }}<br>
                                                        Venue: {{ $training->venue ?? 'N/A' }}
                                                    </p>
                                                @endforeach
                                            @else
                                                <p>No Training Schedules available.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Match Schedules -->
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h3 class="card-title fs-4 fw-bolder text-dark">Match Schedules</h3>
                                            @if(isset($matchSchedules) && $matchSchedules->isNotEmpty())
                                                @foreach ($matchSchedules as $match)
                                                    <div class="fw-bolder text-primary my-3">
                                                        {{ $match->name }}
                                                    </div>
                                                    <p class="text-dark-75 fw-bold fs-6 m-0">
                                                        Date: {{ Carbon::parse($match->date)->format('d F, Y') }}<br>
                                                        Time: {{ $match->time->time ?? 'N/A' }}<br>
                                                        Venue: {{ $match->venue ?? 'N/A' }}
                                                    </p>
                                                @endforeach
                                            @else
                                                <p>No Match Schedules available.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule Notifications -->
                    <div class="col-xl-6">
                        <div class="card card-xl-stretch mb-xl-8">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="fw-bolder text-dark">Schedule Notification</span>
                                </h3>
                            </div>
                            <div class="card-body pt-3">
                                @if(isset($notifications) && $notifications->isNotEmpty())
                                    <div>
                                        @foreach ($notifications as $notification)
                                            <div class="notification-box">
                                                <strong>{{ $notification->message }}</strong><br>
                                                <small>{{ $notification->created_at->format('d F, Y h:i A') }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>No notifications available.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Section -->

                        <div class="col-xl-12">
                            <div class="card card-xl-stretch mb-xl-8">
                                <div class="card-header align-items-center border-0 mt-4">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="fw-bolder text-dark">Attendance Schedule History</span>
                                    </h3>
                                </div>
                                <div class="card-body pt-3">
                                    @if(isset($attendance) && $attendance->isNotEmpty())
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th><strong>Date</strong></th>
                                                    <th><strong>Training Name</strong></th>
                                                    <th><strong>Match Name</strong></th>
                                                    <th><strong>Attendance</strong></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($attendance as $record)
                                                    <tr>
                                                        <td>{{ Carbon::parse($record->date)->format('d F, Y') }}</td>
                                                        <td>{{ $record->training_name ?? 'N/A' }}</td>
                                                        <td>{{ $record->match_name ?? 'N/A' }}</td>
                                                        <td>{{ $record->attendance }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <p>No Attendance Schedule History available.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
        <!--end::Post-->
    </div>
@endsection
