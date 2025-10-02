@extends('layouts.admin')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Admin Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            {{-- Existing Small Boxes (Students, Subjects, Grades, Feedback) --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <a href="{{ route('student.index') }}" class="small-box-footer">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>Students</h3>
                                <p>Manage Students</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person-stalker"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-6">
                    <a href="{{ route('subject.index') }}" class="small-box-footer">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>Subjects</h3>
                                <p>Manage Subjects</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-ios-book"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-6">
                    <a href="{{ route('grades.index') }}" class="small-box-footer">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>Grades</h3>
                                <p>Manage Grades</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-ios-book"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-6">
                    <a href="{{ route('feedback.index') }}" class="small-box-footer">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>Feedback</h3>
                                <p>Manage Feedback</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-chatbubble"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- New Small Boxes for Male and Female Student Counts --}}
            <div class="row mt-4">
                <div class="col-lg-6 col-md-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $totalMaleStudents }}</h3>
                            <p>Total Male Students</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-male"></i>
                        </div>
                        <a href="{{ route('student.index', ['gender' => 'Male']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="small-box bg-fuchsia">
                        <div class="inner">
                            <h3>{{ $totalFemaleStudents }}</h3>
                            <p>Total Female Students</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-female"></i>
                        </div>
                        <a href="{{ route('student.index', ['gender' => 'Female']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tabular Display for Student Gender Distribution by Year Level --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-table mr-2"></i>
                                Student Gender Distribution by Year Level
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Year Level</th>
                                        <th>Male Students</th>
                                        <th>Female Students</th>
                                        <th>Total Students</th>
                                        <th>Male Percentage</th>
                                        <th>Female Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($genderCounts as $count)
                                        <tr>
                                            <td>Year {{ $count->year_level }}</td>
                                            <td>{{ $count->male }}</td>
                                            <td>{{ $count->female }}</td>
                                            <td>{{ $count->male + $count->female }}</td>
                                            <td>
                                                @php
                                                    $total = $count->male + $count->female;
                                                    $malePercentage = $total > 0 ? ($count->male / $total) * 100 : 0;
                                                @endphp
                                                {{ number_format($malePercentage, 2) }}%
                                            </td>
                                            <td>
                                                @php
                                                    $total = $count->male + $count->female;
                                                    $femalePercentage = $total > 0 ? ($count->female / $total) * 100 : 0;
                                                @endphp
                                                {{ number_format($femalePercentage, 2) }}%
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No student data available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white">
                            <small class="text-muted">
                                Last updated: {{ now()->format('F j, Y, g:i a') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bar Graph for Students per Year Level --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar mr-2"></i>
                                Total Students per Year Level
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="studentsYearLevelChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<aside class="control-sidebar control-sidebar-dark"></aside>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('studentsYearLevelChart').getContext('2d');

        // Prepare Data (Year + Total Students)
        const yearLevels = @json($genderCounts->pluck('year_level')->map(fn($y) => "Year " . $y));
        const totalStudents = @json($genderCounts->map(fn($c) => $c->male + $c->female));

        // Define a set of colors, one for each bar
        const barColors = [
            'rgba(255, 99, 132, 0.7)', // Red
            'rgba(54, 162, 235, 0.7)',  // Blue
            'rgba(255, 206, 86, 0.7)',  // Yellow
            'rgba(75, 192, 192, 0.7)',  // Green
            'rgba(153, 102, 255, 0.7)', // Purple
            'rgba(255, 159, 64, 0.7)',  // Orange
            'rgba(199, 199, 199, 0.7)', // Gray
            'rgba(83, 102, 255, 0.7)',  // Indigo
            'rgba(40, 159, 64, 0.7)',   // Dark Green
            'rgba(255, 100, 100, 0.7)'  // Light Red
        ];
        
        // Match border colors with background colors
        const borderColors = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(199, 199, 199, 1)',
            'rgba(83, 102, 255, 1)',
            'rgba(40, 159, 64, 1)',
            'rgba(255, 100, 100, 1)'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: yearLevels,
                datasets: [
                    {
                        label: 'Total Students',
                        data: totalStudents,
                        backgroundColor: barColors.slice(0, totalStudents.length),
                        borderColor: borderColors.slice(0, totalStudents.length),
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>