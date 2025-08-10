@extends('layouts.app')

@section('title', 'Laporan Absensi - Sistem Absensi Siswa')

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
    <h1 class="h3 mb-4 text-gray-800">Laporan Absensi</h1>
    
    <div class="row">
        <div class="col-12">
            <!-- Filter Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.attendance.report') }}" method="GET" class="filter-form">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="rombel_id" class="form-label">Rombel</label>
                                <select class="form-select" id="rombel_id" name="rombel_id">
                                    <option value="">Semua Rombel</option>
                                    @foreach($rombels as $rombel)
                                        <option value="{{ $rombel->id }}" {{ request('rombel_id') == $rombel->id ? 'selected' : '' }}>
                                            {{ $rombel->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="month" class="form-label">Bulan</label>
                                <select class="form-select" id="month" name="month">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ request('month', date('n')) == $i ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="year" class="form-label">Tahun</label>
                                <select class="form-select" id="year" name="year">
                                    @for($i = date('Y'); $i >= date('Y') - 2; $i--)
                                        <option value="{{ $i }}" {{ request('year', date('Y')) == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="" {{ request('status') == '' ? 'selected' : '' }}>Semua</option>
                                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                    <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-2"></i> Filter</button>
                            <a href="{{ route('admin.attendance.export', request()->all()) }}" class="btn btn-success"><i class="fas fa-file-excel me-2"></i> Export Excel</a>
                            <a href="{{ route('admin.attendance.print', request()->all()) }}" class="btn btn-secondary" target="_blank"><i class="fas fa-print me-2"></i> Print</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Attendance Report Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Data Absensi</h6>
                    <div>
                        <span class="badge bg-primary">{{ $attendances->total() }} Data</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Rombel</th>
                                    <th>Status</th>
                                    <th>Check-In</th>
                                    <th>Check-Out</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + $attendances->firstItem() }}</td>
                                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                        <td>{{ $attendance->student->nis }}</td>
                                        <td>{{ $attendance->student->full_name }}</td>
                                        <td>{{ $attendance->student->rombel->name }}</td>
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
                                        <td>{{ $attendance->check_in_time ?? '-' }}</td>
                                        <td>{{ $attendance->check_out_time ?? '-' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info attendance-detail" data-bs-toggle="modal" data-bs-target="#detailModal{{ $attendance->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal{{ $attendance->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $attendance->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="detailModalLabel{{ $attendance->id }}">Detail Absensi - {{ $attendance->student->full_name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p><strong>Nama:</strong> {{ $attendance->student->full_name }}</p>
                                                            <p><strong>NIS:</strong> {{ $attendance->student->nis }}</p>
                                                            <p><strong>Rombel:</strong> {{ $attendance->student->rombel->name }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</p>
                                                            <p><strong>Status:</strong> 
                                                                @if($attendance->status == 'hadir')
                                                                    <span class="badge badge-hadir">Hadir</span>
                                                                @elseif($attendance->status == 'alpha')
                                                                    <span class="badge badge-alpha">Alpha</span>
                                                                @elseif($attendance->status == 'izin')
                                                                    <span class="badge badge-izin">Izin</span>
                                                                @elseif($attendance->status == 'sakit')
                                                                    <span class="badge badge-sakit">Sakit</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h5>Check-In</h5>
                                                            @if($attendance->check_in_time)
                                                                <p><strong>Waktu:</strong> {{ $attendance->check_in_time }}</p>
                                                                <p><strong>Lokasi:</strong> {{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}</p>
                                                                @if($attendance->check_in_photo)
                                                                    <p><strong>Foto:</strong></p>
                                                                    <img src="{{ asset('storage/' . $attendance->check_in_photo) }}" alt="Check-In Photo" class="attendance-photo mb-3">
                                                                @endif
                                                            @else
                                                                <p class="text-muted">Tidak ada data check-in</p>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Check-Out</h5>
                                                            @if($attendance->check_out_time)
                                                                <p><strong>Waktu:</strong> {{ $attendance->check_out_time }}</p>
                                                                <p><strong>Lokasi:</strong> {{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}</p>
                                                                @if($attendance->check_out_photo)
                                                                    <p><strong>Foto:</strong></p>
                                                                    <img src="{{ asset('storage/' . $attendance->check_out_photo) }}" alt="Check-Out Photo" class="attendance-photo mb-3">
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
                                                    
                                                    @if($attendance->status == 'hadir' || $attendance->status == 'alpha')
                                                        <div class="mt-3">
                                                            <form action="{{ route('admin.attendance.update-status', $attendance->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="mb-3">
                                                                    <label for="status" class="form-label">Ubah Status</label>
                                                                    <select class="form-select" id="status" name="status">
                                                                        <option value="hadir" {{ $attendance->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                                        <option value="alpha" {{ $attendance->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                                                                        <option value="izin" {{ $attendance->status == 'izin' ? 'selected' : '' }}>Izin</option>
                                                                        <option value="sakit" {{ $attendance->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="notes" class="form-label">Catatan</label>
                                                                    <textarea class="form-control" id="notes" name="notes" rows="3">{{ $attendance->notes }}</textarea>
                                                                </div>
                                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data absensi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $attendances->links() }}
                    </div>
                </div>
            </div>
            
            <!-- Summary Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Hadir</h5>
                                    <h2 class="card-text">{{ $summary['hadir'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Alpha</h5>
                                    <h2 class="card-text">{{ $summary['alpha'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Izin</h5>
                                    <h2 class="card-text">{{ $summary['izin'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Sakit</h5>
                                    <h2 class="card-text">{{ $summary['sakit'] }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection