@extends('layouts.app')

@section('title', 'Edit Rombel - Sistem Absensi Siswa')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Rombel</h1>
    
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Rombel</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.rombel.update', $rombel->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Rombel</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $rombel->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level" class="form-label">Tingkat</label>
                                    <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                                        <option value="" disabled>Pilih Tingkat</option>
                                        <option value="10" {{ old('level', $rombel->level) == '10' ? 'selected' : '' }}>10</option>
                                        <option value="11" {{ old('level', $rombel->level) == '11' ? 'selected' : '' }}>11</option>
                                        <option value="12" {{ old('level', $rombel->level) == '12' ? 'selected' : '' }}>12</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="grade" class="form-label">Kelas</label>
                                    <select class="form-select @error('grade') is-invalid @enderror" id="grade" name="grade" required>
                                        <option value="" disabled>Pilih Kelas</option>
                                        <option value="A" {{ old('grade', $rombel->grade) == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('grade', $rombel->grade) == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('grade', $rombel->grade) == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('grade', $rombel->grade) == 'D' ? 'selected' : '' }}>D</option>
                                        <option value="E" {{ old('grade', $rombel->grade) == 'E' ? 'selected' : '' }}>E</option>
                                    </select>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="major" class="form-label">Jurusan</label>
                                    <input type="text" class="form-control @error('major') is-invalid @enderror" id="major" name="major" value="{{ old('major', $rombel->major) }}" required>
                                    @error('major')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester</label>
                                    <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                        <option value="" disabled>Pilih Semester</option>
                                        <option value="1" {{ old('semester', $rombel->semester) == '1' ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ old('semester', $rombel->semester) == '2' ? 'selected' : '' }}>2</option>
                                    </select>
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="homeroom_teacher_id" class="form-label">Wali Kelas</label>
                                    <select class="form-select @error('homeroom_teacher_id') is-invalid @enderror" id="homeroom_teacher_id" name="homeroom_teacher_id">
                                        <option value="">Pilih Wali Kelas</option>
                                        @foreach($staffs as $staff)
                                            <option value="{{ $staff->id }}" {{ old('homeroom_teacher_id', $rombel->homeroom_teacher_id) == $staff->id ? 'selected' : '' }}>
                                                {{ $staff->full_name }} ({{ $staff->nip }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('homeroom_teacher_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="academic_year" class="form-label">Tahun Akademik</label>
                                    <input type="text" class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" value="{{ old('academic_year', $rombel->academic_year) }}" required>
                                    @error('academic_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">Status</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $rombel->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Aktif</label>
                                    </div>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.rombel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection