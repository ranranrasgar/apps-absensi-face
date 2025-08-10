@extends('layouts.app')

@section('title', 'Detail Staff - Sistem Absensi Siswa')

@section('styles')
<style>
    .profile-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #f8f9fc;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .profile-card {
        background-color: #fff;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 1.5rem;
    }
    .profile-header {
        background-color: #4e73df;
        color: white;
        padding: 2rem 1.5rem;
        border-radius: 0.35rem 0.35rem 0 0;
        text-align: center;
    }
    .profile-body {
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
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Detail Staff</h1>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-header">
                    @if($staff->photo)
                        <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->full_name }}" class="profile-image mb-3">
                    @else
                        <img src="{{ asset('img/default-profile.png') }}" alt="Default Profile" class="profile-image mb-3">
                    @endif
                    <h4>{{ $staff->full_name }}</h4>
                    <p class="mb-0">{{ $staff->position }}</p>
                </div>
                <div class="profile-body">
                    <div class="info-item">
                        <div class="info-label">NIP</div>
                        <div>{{ $staff->nip }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div>{{ $staff->user->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jenis Kelamin</div>
                        <div>{{ $staff->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Telepon</div>
                        <div>{{ $staff->phone ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Alamat</div>
                        <div>{{ $staff->address ?? '-' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                <a href="{{ route('admin.staff.edit', $staff->id) }}" class="btn btn-primary"><i class="fas fa-edit me-2"></i> Edit</a>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rombel yang Diampu</h6>
                </div>
                <div class="card-body">
                    @if($rombels->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Rombel</th>
                                        <th>Tingkat</th>
                                        <th>Jurusan</th>
                                        <th>Tahun Akademik</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rombels as $index => $rombel)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $rombel->name }}</td>
                                            <td>{{ $rombel->level }}</td>
                                            <td>{{ $rombel->major }}</td>
                                            <td>{{ $rombel->academic_year }}</td>
                                            <td>
                                                @if($rombel->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Tidak Aktif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Staff ini belum menjadi wali kelas dari rombel manapun.</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="text-center py-3">
                        <p class="text-muted">Tidak ada aktivitas terbaru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection