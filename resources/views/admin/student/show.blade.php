@extends('layouts.app')

@section('title', 'Detail Siswa - Sistem Absensi Siswa')

@section('styles')
<style>
    .student-card {
        background-color: #fff;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 1.5rem;
    }
    .student-header {
        background-color: #4e73df;
        color: white;
        padding: 1.5rem;
        border-radius: 0.35rem 0.35rem 0 0;
        text-align: center;
    }
    .student-body {
        padding: 1.5rem;
    }
    .student-photo {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        margin-top: -75px;
        margin-bottom: 1rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .info-item {
        margin-bottom: 1rem;
        border-bottom: 1px solid #e3e6f0;
        padding-bottom: 1rem;
    }
    .info-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .info-label {
        font-weight: bold;
        color: #4e73df;
    }
    .attendance-photo {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 50%;
        border: 1px solid #e3e6f0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Detail Siswa</h1>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="student-card">
                <div class="student-header">
                    <h4>{{ $student->full_name }}</h4>
                    <p class="mb-0">{{ $student->nis }}</p>
                </div>
                <div class="student-body text-center">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->full_name }}" class="student-photo">
                    @else
                        <img src="{{ asset('img/default-profile.png') }}" alt="Default Profile" class="student-photo">
                    @endif
                    
                    <h5 class="mt-3">{{ $student->full_name }}</h5>
                    <p class="text-muted">{{ $student->rombel ? $student->rombel->name : 'Belum ditentukan' }}</p>
                    
                    <div class="d-flex justify-content-center mt-3">
                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }} p-2">
                            {{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('admin.student.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-primary"><i class="fas fa-edit me-2"></i> Edit</a>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Siswa</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">NIS</div>
                                <div>{{ $student->nis }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Nama Lengkap</div>
                                <div>{{ $student->full_name }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Email</div>
                                <div>{{ $student->user->email }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Jenis Kelamin</div>
                                <div>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">Rombel</div>
                                <div>{{ $student->rombel ? $student->rombel->name : 'Belum ditentukan' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Nomor Telepon</div>
                                <div>{{ $student->phone ?: '-' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Alamat</div>
                                <div>{{ $student->address ?: '-' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div>
                                    @if($student->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Absensi</h6>
                    <a href="{{ route('admin.attendance.report', ['student_id' => $student->id]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-chart-bar me-2"></i> Lihat Laporan Lengkap
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Hadir</h5>
                                    <h2 class="card-text">{{ $attendanceSummary['hadir'] ?? 0 }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Alpha</h5>
                                    <h2 class="card-text">{{ $attendanceSummary['alpha'] ?? 0 }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Izin</h5>
                                    <h2 class="card-text">{{ $attendanceSummary['izin'] ?? 0 }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Sakit</h5>
                                    <h2 class="card-text">{{ $attendanceSummary['sakit'] ?? 0 }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($recentAttendance->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentAttendance as $attendance)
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
                                            <td>
                                                @if($attendance->check_in_time)
                                                    {{ \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i:s') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($attendance->check_out_time)
                                                    {{ \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i:s') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#attendanceModal{{ $attendance->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        
                                        <!-- Modal Detail Absensi -->
                                        <div class="modal fade" id="attendanceModal{{ $attendance->id }}" tabindex="-1" aria-labelledby="attendanceModalLabel{{ $attendance->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="attendanceModalLabel{{ $attendance->id }}">Detail Absensi - {{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6 class="font-weight-bold">Check In</h6>
                                                                @if($attendance->check_in_time)
                                                                    <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i:s') }}</p>
                                                                    @if($attendance->check_in_photo)
                                                                        <p><strong>Foto:</strong></p>
                                                                        <img src="{{ asset('storage/' . $attendance->check_in_photo) }}" alt="Check In Photo" class="img-fluid mb-3" style="max-height: 200px;">
                                                                    @endif
                                                                    @if($attendance->check_in_latitude && $attendance->check_in_longitude)
                                                                        <p><strong>Lokasi:</strong> {{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}</p>
                                                                        <div id="checkInMap{{ $attendance->id }}" style="height: 200px; margin-bottom: 15px;"></div>
                                                                    @endif
                                                                @else
                                                                    <p class="text-muted">Tidak ada data check in</p>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6 class="font-weight-bold">Check Out</h6>
                                                                @if($attendance->check_out_time)
                                                                    <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i:s') }}</p>
                                                                    @if($attendance->check_out_photo)
                                                                        <p><strong>Foto:</strong></p>
                                                                        <img src="{{ asset('storage/' . $attendance->check_out_photo) }}" alt="Check Out Photo" class="img-fluid mb-3" style="max-height: 200px;">
                                                                    @endif
                                                                    @if($attendance->check_out_latitude && $attendance->check_out_longitude)
                                                                        <p><strong>Lokasi:</strong> {{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}</p>
                                                                        <div id="checkOutMap{{ $attendance->id }}" style="height: 200px; margin-bottom: 15px;"></div>
                                                                    @endif
                                                                @else
                                                                    <p class="text-muted">Tidak ada data check out</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @if($attendance->notes)
                                                            <div class="mt-3">
                                                                <h6 class="font-weight-bold">Catatan</h6>
                                                                <p>{{ $attendance->notes }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Belum ada data absensi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize maps for each attendance record
        @foreach($recentAttendance as $attendance)
            @if($attendance->check_in_latitude && $attendance->check_in_longitude)
                var checkInMap{{ $attendance->id }} = L.map('checkInMap{{ $attendance->id }}').setView([{{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(checkInMap{{ $attendance->id }});
                L.marker([{{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}]).addTo(checkInMap{{ $attendance->id }});
            @endif
            
            @if($attendance->check_out_latitude && $attendance->check_out_longitude)
                var checkOutMap{{ $attendance->id }} = L.map('checkOutMap{{ $attendance->id }}').setView([{{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(checkOutMap{{ $attendance->id }});
                L.marker([{{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}]).addTo(checkOutMap{{ $attendance->id }});
            @endif
        @endforeach
    });
</script>
@endsection