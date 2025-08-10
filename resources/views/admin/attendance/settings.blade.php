@extends('layouts.app')

@section('title', 'Pengaturan Absensi - Sistem Absensi Siswa')

@section('styles')
<style>
    .settings-card {
        background-color: #f8f9fc;
        border-radius: 0.35rem;
        border: 1px solid #e3e6f0;
    }
    .map-container {
        height: 400px;
        border-radius: 0.35rem;
        border: 1px solid #e3e6f0;
        margin-bottom: 1.5rem;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pengaturan Absensi</h1>
    
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengaturan Absensi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.attendance.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card settings-card p-4 h-100">
                                    <h5 class="mb-3">Waktu Check-In</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="check_in_start" class="form-label">Mulai</label>
                                            <input type="time" class="form-control @error('check_in_start') is-invalid @enderror" id="check_in_start" name="check_in_start" value="{{ old('check_in_start', $settings->check_in_start) }}">
                                            @error('check_in_start')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="check_in_end" class="form-label">Selesai</label>
                                            <input type="time" class="form-control @error('check_in_end') is-invalid @enderror" id="check_in_end" name="check_in_end" value="{{ old('check_in_end', $settings->check_in_end) }}">
                                            @error('check_in_end')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card settings-card p-4 h-100">
                                    <h5 class="mb-3">Waktu Check-Out</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="check_out_start" class="form-label">Mulai</label>
                                            <input type="time" class="form-control @error('check_out_start') is-invalid @enderror" id="check_out_start" name="check_out_start" value="{{ old('check_out_start', $settings->check_out_start) }}">
                                            @error('check_out_start')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="check_out_end" class="form-label">Selesai</label>
                                            <input type="time" class="form-control @error('check_out_end') is-invalid @enderror" id="check_out_end" name="check_out_end" value="{{ old('check_out_end', $settings->check_out_end) }}">
                                            @error('check_out_end')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card settings-card p-4">
                                    <h5 class="mb-3">Lokasi Absensi</h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="location_latitude" class="form-label">Latitude</label>
                                            <input type="text" class="form-control @error('location_latitude') is-invalid @enderror" id="location_latitude" name="location_latitude" value="{{ old('location_latitude', $settings->location_latitude) }}">
                                            @error('location_latitude')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="location_longitude" class="form-label">Longitude</label>
                                            <input type="text" class="form-control @error('location_longitude') is-invalid @enderror" id="location_longitude" name="location_longitude" value="{{ old('location_longitude', $settings->location_longitude) }}">
                                            @error('location_longitude')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="radius_meters" class="form-label">Radius (meter)</label>
                                            <input type="number" class="form-control @error('radius_meters') is-invalid @enderror" id="radius_meters" name="radius_meters" value="{{ old('radius_meters', $settings->radius_meters) }}">
                                            @error('radius_meters')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="map-container" id="map"></div>
                                    <p class="text-muted">Klik pada peta untuk mengatur lokasi absensi</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card settings-card p-4">
                                    <h5 class="mb-3">Status Absensi</h5>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $settings->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Aktifkan Sistem Absensi</label>
                                    </div>
                                    <small class="text-muted">Jika dinonaktifkan, siswa tidak akan dapat melakukan absensi</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan Pengaturan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map
        const map = L.map('map').setView([{{ $settings->location_latitude ?? -6.2088 }}, {{ $settings->location_longitude ?? 106.8456 }}], 15);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Add marker for current location
        let marker = L.marker([{{ $settings->location_latitude ?? -6.2088 }}, {{ $settings->location_longitude ?? 106.8456 }}]).addTo(map);
        
        // Add circle for radius
        let circle = L.circle([{{ $settings->location_latitude ?? -6.2088 }}, {{ $settings->location_longitude ?? 106.8456 }}], {
            color: 'blue',
            fillColor: '#30c',
            fillOpacity: 0.2,
            radius: {{ $settings->radius_meters ?? 100 }}
        }).addTo(map);
        
        // Update marker and circle when clicking on map
        map.on('click', function(e) {
            // Update marker position
            marker.setLatLng(e.latlng);
            
            // Update circle position and radius
            circle.setLatLng(e.latlng);
            circle.setRadius(document.getElementById('radius_meters').value);
            
            // Update form fields
            document.getElementById('location_latitude').value = e.latlng.lat.toFixed(6);
            document.getElementById('location_longitude').value = e.latlng.lng.toFixed(6);
        });
        
        // Update circle radius when radius input changes
        document.getElementById('radius_meters').addEventListener('input', function() {
            circle.setRadius(this.value);
        });
    });
</script>
@endsection