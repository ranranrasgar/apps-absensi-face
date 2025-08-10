@extends('layouts.app')

@section('title', 'Student Dashboard - Sistem Absensi Siswa')

@section('styles')
<style>
    .profile-card {
        border-radius: 0.35rem;
    }
    .profile-card-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        margin: 0 auto;
        display: block;
        border: 5px solid #fff;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .profile-card-body {
        padding: 1.25rem;
        text-align: center;
    }
    .profile-card-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #5a5c69;
        margin-bottom: 0.5rem;
    }
    .profile-card-info {
        color: #858796;
        margin-bottom: 0.25rem;
    }
    .attendance-status {
        font-size: 1.2rem;
        font-weight: 700;
        padding: 0.5rem;
        border-radius: 0.35rem;
        margin-bottom: 1rem;
        text-align: center;
    }
    .status-present {
        background-color: #1cc88a;
        color: white;
    }
    .status-absent {
        background-color: #e74a3b;
        color: white;
    }
    .status-leave {
        background-color: #f6c23e;
        color: white;
    }
    .status-pending {
        background-color: #4e73df;
        color: white;
    }
    .attendance-time {
        font-size: 0.9rem;
        color: #858796;
        margin-bottom: 0.5rem;
    }
    .attendance-action {
        margin-top: 1rem;
    }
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
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Siswa</h1>
    
    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow profile-card">
                <div class="card-body profile-card-body">
                    <img src="{{ asset('storage/' . $student->photo) }}" class="profile-card-img mb-3" alt="{{ $student->full_name }}" onerror="this.src='https://via.placeholder.com/150'">
                    <h4 class="profile-card-name">{{ $student->full_name }}</h4>
                    <p class="profile-card-info">NIS: {{ $student->nis }}</p>
                    <p class="profile-card-info">NISN: {{ $student->nisn }}</p>
                    <p class="profile-card-info">Rombel: {{ $student->rombel->name }}</p>
                    <p class="profile-card-info">Tahun Ajaran: {{ $student->rombel->academic_year }}</p>
                </div>
            </div>
        </div>
        
        <!-- Today's Attendance Card -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Absensi Hari Ini</h6>
                </div>
                <div class="card-body">
                    @if($todayAttendance)
                        @if($todayAttendance->status == 'hadir')
                            <div class="attendance-status status-present">Hadir</div>
                        @elseif($todayAttendance->status == 'alpha')
                            <div class="attendance-status status-absent">Alpha</div>
                        @else
                            <div class="attendance-status status-leave">{{ ucfirst($todayAttendance->status) }}</div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Check-In</h5>
                                @if($todayAttendance->check_in_time)
                                    <p class="attendance-time"><i class="fas fa-clock me-2"></i> {{ $todayAttendance->check_in_time }}</p>
                                    <p class="attendance-time"><i class="fas fa-map-marker-alt me-2"></i> {{ $todayAttendance->check_in_latitude }}, {{ $todayAttendance->check_in_longitude }}</p>
                                @else
                                    <p class="text-muted">Belum check-in</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h5>Check-Out</h5>
                                @if($todayAttendance->check_out_time)
                                    <p class="attendance-time"><i class="fas fa-clock me-2"></i> {{ $todayAttendance->check_out_time }}</p>
                                    <p class="attendance-time"><i class="fas fa-map-marker-alt me-2"></i> {{ $todayAttendance->check_out_latitude }}, {{ $todayAttendance->check_out_longitude }}</p>
                                @else
                                    <p class="text-muted">Belum check-out</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="attendance-action text-center">
                            @if(!$todayAttendance->check_in_time)
                                <a href="{{ route('student.attendance') }}" class="btn btn-primary">Check-In Sekarang</a>
                            @elseif(!$todayAttendance->check_out_time)
                                <a href="{{ route('student.attendance') }}" class="btn btn-success">Check-Out Sekarang</a>
                            @else
                                <span class="badge bg-success">Absensi Hari Ini Selesai</span>
                            @endif
                        </div>
                    @else
                        <div class="attendance-status status-pending">Belum Absen</div>
                        <p class="text-center">Anda belum melakukan absensi hari ini.</p>
                        <div class="attendance-action text-center">
                            <a href="{{ route('student.attendance') }}" class="btn btn-primary">Absen Sekarang</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Monthly Stats Row -->
    <div class="row mb-4">
        <!-- Present Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card stat-card-success shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Hadir Bulan Ini</div>
                            <div class="stat-card-value">{{ $presentCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absent Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card stat-card-danger shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Alpha Bulan Ini</div>
                            <div class="stat-card-value">{{ $absentCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leave Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card stat-card-warning shadow h-100">
                <div class="card-body stat-card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="stat-card-title">Izin/Sakit Bulan Ini</div>
                            <div class="stat-card-value">{{ $leaveCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-circle stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Attendance History -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Absensi Terbaru</h6>
                    <a href="{{ route('student.attendance.history') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Check-In</th>
                                    <th>Check-Out</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttendances as $attendance)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                        <td>
                                            @if($attendance->status == 'hadir')
                                                <span class="badge bg-success">Hadir</span>
                                            @elseif($attendance->status == 'alpha')
                                                <span class="badge bg-danger">Alpha</span>
                                            @elseif($attendance->status == 'izin')
                                                <span class="badge bg-warning">Izin</span>
                                            @elseif($attendance->status == 'sakit')
                                                <span class="badge bg-warning">Sakit</span>
                                            @endif
                                        </td>
                                        <td>{{ $attendance->check_in_time ?? '-' }}</td>
                                        <td>{{ $attendance->check_out_time ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data absensi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance Settings Card -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Absensi</h6>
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
                            <p>Absensi hanya dapat dilakukan dalam radius {{ $settings->radius_meters }} meter dari lokasi yang ditentukan.</p>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> Pastikan GPS aktif dan izin lokasi diberikan saat melakukan absensi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection