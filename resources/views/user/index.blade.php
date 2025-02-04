@php
    use Carbon\Carbon;
@endphp
@extends('layouts.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Dashboard
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                    </h1>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="row g-5 g-xl-8">
                    <!-- Training Statistics -->
                    <div class="col-xl-6">
                        <div class="card card-xl-stretch mb-5 mb-xl-8">
                            <div class="card-header align-items-center border-0 mt-3">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="fw-bolder text-dark fs-3">Training Statistics</span>
                                </h3>
                            </div>
                            <div class="card-body pt-5">
                                <div class="d-flex mb-7">
                                    <a href="{{ route('schedule-management') }}" class="fs-5 text-gray-800 text-hover-primary fw-bolder">All Schedule</a>
                                </div>
                                <div class="d-flex mb-7">
                                    <a href="{{ route('approvedSchedulesAll') }}" class="fs-5 text-gray-800 text-hover-primary fw-bolder">All Completed Schedule</a>
                                </div>
                                <div class="d-flex mb-7">
                                    <a href="{{ route('deletedSchedules') }}" class="fs-5 text-gray-800 text-hover-primary fw-bolder">All Deleted Schedule</a>
                                </div>
                                <!-- Graph Section -->
                                <div class="mt-5">
                                    <h5 class="fw-bold">Schedule and Players by Group</h5>
                                    <canvas id="scheduleGraph"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Upcoming Schedule -->
                    <div class="col-xl-6">
                        <div class="card card-xl-stretch mb-xl-8">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <a href="{{ route('schedule-management') }}" class="fw-bolder text-dark">Upcoming Schedule</a>
                                </h3>
                            </div>
                            <div class="card-body pt-3">
                                @if(isset($upcomingSchedules) && $upcomingSchedules->isNotEmpty())
                                    @foreach ($upcomingSchedules as $schedule)
                                        <div class="d-flex align-items-sm-center mb-7">
                                            <div class="d-flex flex-row-fluid flex-wrap align-items-center">
                                                <div class="flex-grow-1 me-2">
                                                    <span class="text-gray-800 fw-bolder fs-6">
                                                        {{ $schedule->name ?? 'Schedule Name Unavailable' }}
                                                    </span>
                                                    <span class="text-muted fw-bold d-block pt-1">
                                                        Date: {{ isset($schedule->date) ? Carbon::parse($schedule->date)->format('d F, Y') : 'N/A' }}
                                                        | Time: {{ $schedule->time->time ?? 'N/A' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">No upcoming schedules available.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Adding ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('scheduleGraph').getContext('2d');

        const groupLabels = @json($groupSchedules->pluck('group_name') ?? []);
        const trainingSchedules = @json($groupSchedules->pluck('training_schedules') ?? []);
        const matchSchedules = @json($groupSchedules->pluck('match_schedules') ?? []);
        const totalPlayers = @json($groupPlayers->pluck('total_players') ?? []);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: groupLabels,
                datasets: [
                    {
                        label: 'Training Schedules',
                        data: trainingSchedules,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                    },
                    {
                        label: 'Match Schedules',
                        data: matchSchedules,
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    },
                    {
                        label: 'Total Players',
                        data: totalPlayers,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    </script>
@endsection
