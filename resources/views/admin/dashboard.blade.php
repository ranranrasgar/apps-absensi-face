@extends('layouts.app')

@section('title', 'Admin Dashboard - Sistem Absensi Siswa')

@section('styles')
<style>
    .stat-card {
        border-left: 4px solid;
        border-radius: 0.35rem;
    }
    .stat-card-primary {
        border-left-color: #4e73df;
    }
    .stat-card-success {
        border-left-color: #1cc88a;
    }
    .stat-card-info {
        border-left-color: #36b9cc;
    }
    .stat-card-warning {
        border-left-color: #f6c23e;
    }
    .stat-card-danger {
        border-left-color: #e74a3b;
    }
    .stat-card-body {
        padding: 1.25rem;
    }
    .stat-card-title {
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 700;
        color: #858796;
        margin-bottom: 0.25rem;
    }
    .stat-card-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #5a5c69;
        margin-bottom: 0;
    }
    .stat-card-icon {
        font-size: 2rem;
        color: #dddfeb;
    }
    .chart-container {
        height: 20rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>
    
    <!-- Stats Row -->
    <div class="row mb-4">
        <!-- Total Students Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card stat-card-primary shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Total Siswa</div>
                            <div class="stat-card-value">{{ $studentCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Rombel Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card stat-card-success shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Total Rombel</div>
                            <div class="stat-card-value">{{ $rombelCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Staff Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card stat-card-info shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Total Staff</div>
                            <div class="stat-card-value">{{ $staffCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Attendance Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card stat-card-warning shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Absensi Hari Ini</div>
                            <div class="stat-card-value">{{ $todayAttendanceCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Today's Attendance Stats -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Absensi Hari Ini</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="todayAttendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Attendance Stats -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Absensi Bulanan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="monthlyAttendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Settings Card -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengaturan Absensi Saat Ini</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Waktu Absensi</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Check-In</th>
                                    <td>{{ $settings->check_in_start }} - {{ $settings->check_in_end }}</td>
                                </tr>
                                <tr>
                                    <th>Check-Out</th>
                                    <td>{{ $settings->check_out_start }} - {{ $settings->check_out_end }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Lokasi Absensi</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Koordinat</th>
                                    <td>{{ $settings->location_latitude }}, {{ $settings->location_longitude }}</td>
                                </tr>
                                <tr>
                                    <th>Radius</th>
                                    <td>{{ $settings->radius_meters }} meter</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($settings->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <a href="{{ route('attendance.settings') }}" class="btn btn-primary">Edit Pengaturan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Today's Attendance Chart
        const todayCtx = document.getElementById('todayAttendanceChart').getContext('2d');
        const todayAttendanceChart = new Chart(todayCtx, {
            type: 'pie',
            data: {
                labels: ['Hadir', 'Alpha', 'Izin/Sakit'],
                datasets: [{
                    data: [{{ $todayPresentCount }}, {{ $todayAbsentCount }}, {{ $todayLeaveCount }}],
                    backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
                    hoverBackgroundColor: ['#17a673', '#d52a1a', '#f4b619'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
            },
        });

        // Monthly Attendance Chart
        const monthlyCtx = document.getElementById('monthlyAttendanceChart').getContext('2d');
        const monthlyAttendanceChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: [@foreach($monthlyStats as $stat) {{ $stat['date'] }}, @endforeach],
                datasets: [{
                    label: 'Kehadiran',
                    data: [@foreach($monthlyStats as $stat) {{ $stat['count'] }}, @endforeach],
                    lineTension: 0.3,
                    backgroundColor: "rgba(78, 115, 223, 0.05)",
                    borderColor: "rgba(78, 115, 223, 1)",
                    pointRadius: 3,
                    pointBackgroundColor: "rgba(78, 115, 223, 1)",
                    pointBorderColor: "rgba(78, 115, 223, 1)",
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                    pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    fill: true,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Tanggal'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Jumlah Siswa'
                        },
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            },
        });
    });
</script>
@endsection