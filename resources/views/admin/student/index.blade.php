@extends('layouts.app')

@section('title', 'Manajemen Siswa - Sistem Absensi Siswa')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Siswa</h1>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
            <div>
                <a href="{{ route('admin.student.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-2"></i> Tambah Siswa
                </a>
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import me-2"></i> Import Siswa
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="rombelFilter">Filter Rombel:</label>
                        <select class="form-control" id="rombelFilter">
                            <option value="">Semua Rombel</option>
                            @foreach($rombels as $rombel)
                                <option value="{{ $rombel->id }}">{{ $rombel->name }} - {{ $rombel->level }} {{ $rombel->major }} {{ $rombel->grade }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="statusFilter">Filter Status:</label>
                        <select class="form-control" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="studentsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Rombel</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td class="text-center">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->full_name }}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('img/default-profile.png') }}" alt="Default Profile" class="rounded-circle" width="40" height="40">
                                @endif
                            </td>
                            <td>{{ $student->nis }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->user->email }}</td>
                            <td>{{ $student->rombel ? $student->rombel->name : 'Belum ditentukan' }}</td>
                            <td>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>
                                @if($student->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('admin.student.show', $student->id) }}" class="btn btn-info btn-sm me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.student.edit', $student->id) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.student.destroy', $student->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.student.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="importFile" class="form-label">File Excel (.xlsx)</label>
                        <input class="form-control" type="file" id="importFile" name="file" accept=".xlsx" required>
                    </div>
                    <div class="mb-3">
                        <label for="importRombel" class="form-label">Rombel (Opsional)</label>
                        <select class="form-control" id="importRombel" name="rombel_id">
                            <option value="">Pilih Rombel</option>
                            @foreach($rombels as $rombel)
                                <option value="{{ $rombel->id }}">{{ $rombel->name }} - {{ $rombel->level }} {{ $rombel->major }} {{ $rombel->grade }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Jika dipilih, semua siswa yang diimport akan masuk ke rombel ini.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var table = $('#studentsTable').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json'
            }
        });
        
        // Filter by rombel
        $('#rombelFilter').on('change', function() {
            var rombelId = $(this).val();
            table.column(4).search(rombelId ? $(this).find('option:selected').text() : '').draw();
        });
        
        // Filter by status
        $('#statusFilter').on('change', function() {
            var status = $(this).val();
            var searchTerm = '';
            
            if (status === '1') {
                searchTerm = 'Aktif';
            } else if (status === '0') {
                searchTerm = 'Tidak Aktif';
            }
            
            table.column(6).search(searchTerm).draw();
        });
    });
</script>
@endsection