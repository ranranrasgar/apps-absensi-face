@extends('layouts.app')

@section('title', 'Riwayat Absensi - Sistem Absensi Siswa')

@section('styles')
<style>
    .filter-form {
        background-color: #f8f9fc;
        padding: 1rem;
        border-radius: 0.35rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e3e6f0;
    }
    .attendance-badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.35rem;
    }
    .badge-hadir {
        background-color: #1cc88a;
        color: white;
    }
    .badge-alpha {
        background-color: #e74a3b;
        color: white;
    }
    .badge-izin {
        background-color: #f6c23e;
        color: white;
    }
    .badge-sakit {
        background-color: #f6c23e;
        color: white;
    }
    .attendance-detail {
        cursor: pointer;
    }
    .attendance-photo {
        max-width: 100%;
        border-radius: 0.35rem;
        border: 1px solid #e3e6f0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Riwayat Absensi</h1>
    
    <div class="row">
        <div class="col-12">
            <!-- Filter Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.attendance.history') }}" method="GET" class="filter-form">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label for="month" class="form-label">Bulan</label>
                                    <select class="form-select" id="month" name="month">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label for="year" class="form-label">Tahun</label>
                                    <select class="form-select" id="year" name="year">
                                        @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="mb-3 w-100">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-2"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Attendance History Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Data Absensi</h6>
                    <div>
                        <span class="badge bg-primary">{{ count($attendances) }} Data</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Check-In</th>
                                    <th>Check-Out</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                        <td>
                                            @if($attendance->status == 'hadir')
                                                <span class="badge badge-hadir">Hadir</span>
                                            @elseif($attendance->status == 'alpha')
                                                <span class="badge badge-alpha">Alpha</span>
                                            @elseif($attendance->status == 'izin')
                                                <span class="badge badge-izin">Izin</span>
                                            @elseif($attendance->status == 'sakit')
                                                <span class="badge badge-sakit">Sakit</span>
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
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $attendance->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <!-- Detail Modal -->
                                            <div class="modal fade" id="detailModal{{ $attendance->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $attendance->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="detailModalLabel{{ $attendance->id }}">Detail Absensi - {{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <h5>Check-In</h5>
                                                                    @if($attendance->check_in_time)
                                                                        <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i:s') }}</p>
                                                                        <p><strong>Lokasi:</strong> {{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}</p>
                                                                        @if($attendance->check_in_photo)
                                                                            <div class="mb-3">
                                                                                <p><strong>Foto:</strong></p>
                                                                                <img src="{{ asset('storage/' . $attendance->check_in_photo) }}" class="attendance-photo" alt="Check-in Photo">
                                                                            </div>
                                                                        @endif
                                                                    @else
                                                                        <p class="text-muted">Tidak ada data check-in</p>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h5>Check-Out</h5>
                                                                    @if($attendance->check_out_time)
                                                                        <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i:s') }}</p>
                                                                        <p><strong>Lokasi:</strong> {{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}</p>
                                                                        @if($attendance->check_out_photo)
                                                                            <div class="mb-3">
                                                                                <p><strong>Foto:</strong></p>
                                                                                <img src="{{ asset('storage/' . $attendance->check_out_photo) }}" class="attendance-photo" alt="Check-out Photo">
                                                                            </div>
                                                                        @endif
                                                                    @else
                                                                        <p class="text-muted">Tidak ada data check-out</p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            @if($attendance->notes)
                                                                <div class="mt-3">
                                                                    <h5>Catatan</h5>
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
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data absensi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection