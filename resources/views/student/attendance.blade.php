@extends('layouts.app')

@section('title', 'Absensi - Sistem Absensi Siswa')

@section('styles')
<style>
    .camera-container {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
        position: relative;
    }
    #video {
        width: 100%;
        border-radius: 10px;
        border: 3px solid #4e73df;
    }
    #canvas {
        display: none;
    }
    .camera-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border: 2px dashed #4e73df;
        border-radius: 10px;
        pointer-events: none;
    }
    .camera-controls {
        margin-top: 1rem;
        text-align: center;
    }
    .status-card {
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    .status-card h4 {
        margin-bottom: 1rem;
    }
    .status-card p {
        margin-bottom: 0.5rem;
    }
    .status-pending {
        background-color: #f8f9fc;
        border: 1px solid #4e73df;
    }
    .status-success {
        background-color: #eafaf1;
        border: 1px solid #1cc88a;
    }
    .status-warning {
        background-color: #fff9e6;
        border: 1px solid #f6c23e;
    }
    .status-danger {
        background-color: #feecec;
        border: 1px solid #e74a3b;
    }
    .location-info {
        margin-top: 1rem;
        padding: 1rem;
        background-color: #f8f9fc;
        border-radius: 10px;
        border: 1px solid #e3e6f0;
    }
    .location-info p {
        margin-bottom: 0.5rem;
    }
    .attendance-time {
        font-size: 2rem;
        font-weight: 700;
        color: #4e73df;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Absensi</h1>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Attendance Status Card -->
            @if(isset($todayAttendance) && $todayAttendance)
                @if($todayAttendance->check_in_time && $todayAttendance->check_out_time)
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="status-card status-success">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h4>Absensi Hari Ini Selesai</h4>
                                <p>Anda telah melakukan check-in dan check-out hari ini.</p>
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <h5>Check-In</h5>
                                        <p class="attendance-time">{{ $todayAttendance->check_in_time }}</p>
                                        <p><i class="fas fa-map-marker-alt me-2"></i> {{ $todayAttendance->check_in_latitude }}, {{ $todayAttendance->check_in_longitude }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Check-Out</h5>
                                        <p class="attendance-time">{{ $todayAttendance->check_out_time }}</p>
                                        <p><i class="fas fa-map-marker-alt me-2"></i> {{ $todayAttendance->check_out_latitude }}, {{ $todayAttendance->check_out_longitude }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($todayAttendance->check_in_time)
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="status-card status-warning">
                                <i class="fas fa-exclamation-circle fa-3x text-warning mb-3"></i>
                                <h4>Check-In Selesai</h4>
                                <p>Anda telah melakukan check-in hari ini pada {{ $todayAttendance->check_in_time }}.</p>
                                <p>Jangan lupa untuk melakukan check-out sebelum pulang.</p>
                            </div>
                            
                            <!-- Check-Out Form -->
                            <div class="card mt-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Check-Out</h6>
                                </div>
                                <div class="card-body">
                                    <form id="checkoutForm" action="{{ route('student.attendance.check-out') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="camera-container mb-4">
                                            <video id="video" autoplay></video>
                                            <canvas id="canvas"></canvas>
                                            <div class="camera-overlay"></div>
                                        </div>
                                        
                                        <input type="hidden" name="face_image" id="photo">
                                        <input type="hidden" name="latitude" id="latitude">
                                        <input type="hidden" name="longitude" id="longitude">
                                        
                                        <div class="location-info mb-4">
                                            <h5><i class="fas fa-map-marker-alt me-2"></i> Informasi Lokasi</h5>
                                            <p id="locationStatus">Mendapatkan lokasi...</p>
                                            <p id="locationCoords"></p>
                                            <p id="locationDistance"></p>
                                        </div>
                                        
                                        <div class="camera-controls">
                                            <button type="button" id="captureBtn" class="btn btn-primary btn-lg"><i class="fas fa-camera me-2"></i> Ambil Foto</button>
                                            <button type="submit" id="submitBtn" class="btn btn-success btn-lg" disabled><i class="fas fa-check me-2"></i> Check-Out</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- Check-In Form -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Check-In</h6>
                    </div>
                    <div class="card-body">
                        <div class="status-card status-pending mb-4">
                            <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                            <h4>Waktu Absensi</h4>
                            <p>Check-In: {{ $settings->check_in_start }} - {{ $settings->check_in_end }}</p>
                            <p>Check-Out: {{ $settings->check_out_start }} - {{ $settings->check_out_end }}</p>
                            <p class="attendance-time" id="currentTime">00:00:00</p>
                        </div>
                        
                        <form id="checkinForm" action="{{ route('student.attendance.check-in') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="camera-container mb-4">
                                <video id="video" autoplay></video>
                                <canvas id="canvas"></canvas>
                                <div class="camera-overlay"></div>
                            </div>
                            
                            <input type="hidden" name="face_image" id="photo">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            
                            <div class="location-info mb-4">
                                <h5><i class="fas fa-map-marker-alt me-2"></i> Informasi Lokasi</h5>
                                <p id="locationStatus">Mendapatkan lokasi...</p>
                                <p id="locationCoords"></p>
                                <p id="locationDistance"></p>
                            </div>
                            
                            <div class="camera-controls">
                                <button type="button" id="captureBtn" class="btn btn-primary btn-lg"><i class="fas fa-camera me-2"></i> Ambil Foto</button>
                                <button type="submit" id="submitBtn" class="btn btn-success btn-lg" disabled><i class="fas fa-check me-2"></i> Check-In</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Current time display
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID');
        document.getElementById('currentTime').textContent = timeString;
    }
    
    setInterval(updateTime, 1000);
    updateTime();
    
    // Camera functionality
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const submitBtn = document.getElementById('submitBtn');
    const photoInput = document.getElementById('photo');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const locationStatus = document.getElementById('locationStatus');
    const locationCoords = document.getElementById('locationCoords');
    const locationDistance = document.getElementById('locationDistance');
    
    // Fix for multiple elements with same ID
    if (document.querySelectorAll('#video').length > 1) {
        document.querySelectorAll('#video').forEach((el, index) => {
            if (index > 0) el.id = 'video-' + index;
        });
    }
    
    if (document.querySelectorAll('#canvas').length > 1) {
        document.querySelectorAll('#canvas').forEach((el, index) => {
            if (index > 0) el.id = 'canvas-' + index;
        });
    }
    
    if (document.querySelectorAll('#photo').length > 1) {
        document.querySelectorAll('#photo').forEach((el, index) => {
            if (index > 0) el.id = 'photo-' + index;
        });
    }
    
    if (document.querySelectorAll('#latitude').length > 1) {
        document.querySelectorAll('#latitude').forEach((el, index) => {
            if (index > 0) el.id = 'latitude-' + index;
        });
    }
    
    if (document.querySelectorAll('#longitude').length > 1) {
        document.querySelectorAll('#longitude').forEach((el, index) => {
            if (index > 0) el.id = 'longitude-' + index;
        });
    }
    
    // School location from settings
    const schoolLatitude = {{ $settings->location_latitude ?? 0 }};
    const schoolLongitude = {{ $settings->location_longitude ?? 0 }};
    const allowedRadius = {{ $settings->radius_meters ?? 100 }};
    
    let stream;
    let userLatitude;
    let userLongitude;
    let withinRadius = false;
    
    // Start camera
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
        } catch (err) {
            console.error('Error accessing camera:', err);
            alert('Tidak dapat mengakses kamera. Pastikan kamera aktif dan izin diberikan.');
        }
    }
    
    // Calculate distance between two coordinates in meters
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // Earth radius in meters
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;
        
        const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                Math.cos(φ1) * Math.cos(φ2) *
                Math.sin(Δλ/2) * Math.sin(Δλ/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        const distance = R * c;
        
        return distance;
    }
    
    // Get user location
    function getUserLocation() {
        if (navigator.geolocation) {
            locationStatus.textContent = 'Mendapatkan lokasi...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    userLatitude = position.coords.latitude;
                    userLongitude = position.coords.longitude;
                    
                    latitudeInput.value = userLatitude;
                    longitudeInput.value = userLongitude;
                    
                    locationCoords.textContent = `Koordinat: ${userLatitude.toFixed(6)}, ${userLongitude.toFixed(6)}`;
                    
                    // Calculate distance from school
                    const distance = calculateDistance(userLatitude, userLongitude, schoolLatitude, schoolLongitude);
                    locationDistance.textContent = `Jarak dari sekolah: ${distance.toFixed(0)} meter`;
                    
                    // Check if within allowed radius
                    withinRadius = distance <= allowedRadius;
                    
                    if (withinRadius) {
                        locationStatus.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Anda berada dalam radius yang diizinkan</span>';
                    } else {
                        locationStatus.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Anda berada di luar radius yang diizinkan</span>';
                    }
                    
                    // Enable/disable submit button based on location and photo
                    updateSubmitButton();
                },
                (error) => {
                    console.error('Error getting location:', error);
                    locationStatus.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-circle"></i> Tidak dapat mendapatkan lokasi. Pastikan GPS aktif dan izin diberikan.</span>';
                }
            );
        } else {
            locationStatus.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-circle"></i> Browser Anda tidak mendukung geolokasi.</span>';
        }
    }
    
    // Capture photo
    captureBtn.addEventListener('click', () => {
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        const dataUrl = canvas.toDataURL('image/jpeg');
        photoInput.value = dataUrl;
        
        // Show preview
        video.style.display = 'none';
        canvas.style.display = 'block';
        captureBtn.textContent = 'Ambil Ulang';
        captureBtn.classList.remove('btn-primary');
        captureBtn.classList.add('btn-secondary');
        
        // Enable/disable submit button based on location and photo
        updateSubmitButton();
    });
    
    // Update submit button state
    function updateSubmitButton() {
        if (photoInput.value && withinRadius) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        startCamera();
        getUserLocation();
        
        // Refresh location every 30 seconds
        setInterval(getUserLocation, 30000);
    });
    
    // Clean up on page unload
    window.addEventListener('beforeunload', () => {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
    });
</script>
@endsection