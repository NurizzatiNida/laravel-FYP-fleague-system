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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Dashboard</h1>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!-- Summary Row -->
                <div class="row g-5 g-xl-8">
                    <!-- Summary Section -->
                    <div class="col-xl-6">
                        <div class="card card-xxl-stretch mb-5 mb-xl-8" style="background-color: #d0e1ea">
                            <div class="card-body d-flex flex-column">
                                <a href="#" class="text-dark text-hover-primary fw-bolder fs-3">Summary</a>
                                <div class="row g-0 mt-10">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-9 me-2">
                                            <div class="symbol symbol-40px me-3">
                                                <div class="symbol-label bg-white bg-opacity-50">
                                                    <i class="fas fa-dumbbell svg-icon svg-icon-1 svg-icon-dark"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fs-5 text-dark fw-bolder lh-1">{{ $totalTraining }}</div>
                                                <div class="fs-7 text-gray-600 fw-bold">Total Trainings</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center mb-9 ms-2">
                                            <div class="symbol symbol-40px me-3">
                                                <div class="symbol-label bg-white bg-opacity-50">
                                                    <i class="fas fa-gamepad svg-icon svg-icon-1 svg-icon-dark"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fs-5 text-dark fw-bolder lh-1">{{ $totalMatch }}</div>
                                                <div class="fs-7 text-gray-600 fw-bold">Total Matches</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center me-2">
                                            <div class="symbol symbol-40px me-3">
                                                <div class="symbol-label bg-white bg-opacity-50">
                                                    <i class="fas fa-users svg-icon svg-icon-1 svg-icon-dark"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fs-5 text-dark fw-bolder lh-1">{{ $totalplayer }}</div>
                                                <div class="fs-7 text-gray-600 fw-bold">Total Players</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center ms-2">
                                            <div class="symbol symbol-40px me-3">
                                                <div class="symbol-label bg-white bg-opacity-50">
                                                    <i class="fas fa-chalkboard-teacher svg-icon svg-icon-1 svg-icon-dark"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fs-5 text-dark fw-bolder lh-1">{{ $totalcoach }}</div>
                                                <div class="fs-7 text-gray-600 fw-bold">Total Coaches</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Club Report -->
                    <div class="col-xl-6">
                        <div class="card card-xl-stretch mb-xl-8" style="background-color: #d0e1ea">
                            <div class="card-body d-flex flex-column">
                                <a href="#" class="text-dark text-hover-primary fw-bolder fs-3">Club Report</a>
                                <table class="table table-borderless mt-3">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($latestTraining)
                                            <tr>
                                                <td>{{ $latestTraining->name }}</td>
                                                <td>{{ Carbon::parse($latestTraining->date)->format('d-m-Y') }}</td>
                                                <td>{{ $latestTraining->status }}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="3">No Training Report Available</td>
                                            </tr>
                                        @endif
                                        @if ($latestMatch)
                                            <tr>
                                                <td>{{ $latestMatch->name }}</td>
                                                <td>{{ Carbon::parse($latestMatch->date)->format('d-m-Y') }}</td>
                                                <td>{{ $latestMatch->status }}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="3">No Match Report Available</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Overview Chart -->
                <div class="row g-5 g-xl-8">
                    <div class="col-xl-5">
                        <div class="card card-xl-stretch mb-xl-8" style="background-color: #fef8f8; border-radius: 15px;">
                            <div class="card-header border-0 pt-5">
                                <h3 class="card-title fw-bolder fs-3 mb-1" style="color: #e91e63;">Activity Overview</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="activityOverviewChart" style="height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- List of Coaches -->
                    <div class="col-xl-7">
                        <div class="card card-xl-stretch mb-xl-8">
                            <div class="card-header border-0">
                                <h3 class="card-title fw-bolder text-dark">Coaches</h3>
                            </div>
                            <div class="card-body pt-2">
                                <div class="row">
                                    <div class="col-6">
                                        @foreach ($listCoach->chunk($listCoach->count() / 2)[0] as $coach)
                                            <div class="mb-3">
                                                <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">
                                                    {{ $coach->user->name ?? 'Unknown Coach' }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="col-6">
                                        @foreach ($listCoach->chunk($listCoach->count() / 2)[1] as $coach)
                                            <div class="mb-3">
                                                <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">
                                                    {{ $coach->user->name ?? 'Unknown Coach' }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('activityOverviewChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Total Trainings', 'Total Matches'],
                    datasets: [{
                        label: 'Count',
                        data: [{{ $totalTraining }}, {{ $totalMatch }}],
                        backgroundColor: ['#f48fb1', '#90caf9'],
                        borderRadius: 15,
                    }],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'Monthly Activities',
                            font: { size: 16 },
                            color: '#555',
                        },
                    },
                    scales: {
                        y: { beginAtZero: true },
                    },
                },
            });
        });
    </script>
@endsection
