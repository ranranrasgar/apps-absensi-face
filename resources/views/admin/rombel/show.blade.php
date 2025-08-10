@extends('layouts.app')

@section('title', 'Detail Rombel - Sistem Absensi Siswa')

@section('styles')
<style>
    .rombel-card {
        background-color: #fff;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 1.5rem;
    }
    .rombel-header {
        background-color: #4e73df;
        color: white;
        padding: 1.5rem;
        border-radius: 0.35rem 0.35rem 0 0;
    }
    .rombel-body {
        padding: 1.5rem;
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
    .student-photo {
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
    <h1 class="h3 mb-4 text-gray-800">Detail Rombel</h1>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="rombel-card">
                <div class="rombel-header">
                    <h4>{{ $rombel->name }}</h4>
                    <p class="mb-0">{{ $rombel->level }} {{ $rombel->major }} {{ $rombel->grade }}</p>
                </div>
                <div class="rombel-body">
                    <div class="info-item">
                        <div class="info-label">Wali Kelas</div>
                        <div>{{ $rombel->homeroomTeacher ? $rombel->homeroomTeacher->full_name : 'Belum ditentukan' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tahun Akademik</div>
                        <div>{{ $rombel->academic_year }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Semester</div>
                        <div>{{ $rombel->semester }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jumlah Siswa</div>
                        <div>{{ $students->count() }} Siswa</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div>
                            @if($rombel->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('admin.rombel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                <a href="{{ route('admin.rombel.edit', $rombel->id) }}" class="btn btn-primary"><i class="fas fa-edit me-2"></i> Edit</a>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
                    <a href="{{ route('admin.student.create', ['rombel_id' => $rombel->id]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-2"></i> Tambah Siswa
                    </a>
                </div>
                <div class="card-body">
                    @if($students->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="studentsTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>NIS</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $index => $student)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if($student->photo)
                                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->full_name }}" class="student-photo">
                                                @else
                                                    <img src="{{ asset('img/default-profile.png') }}" alt="Default Profile" class="student-photo">
                                                @endif
                                            </td>
                                            <td>{{ $student->nis }}</td>
                                            <td>{{ $student->full_name }}</td>
                                            <td>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                            <td>
                                                @if($student->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Tidak Aktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.student.show', $student->id) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.student.edit', $student->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Belum ada siswa dalam rombel ini.</p>
                            <a href="{{ route('admin.student.create', ['rombel_id' => $rombel->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Tambah Siswa
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Absensi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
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
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.attendance.report', ['rombel_id' => $rombel->id]) }}" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-2"></i> Lihat Laporan Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable
        $('#studentsTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            responsive: true,
            pageLength: 10,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json'
            }
        });
    });
</script>
@endsection