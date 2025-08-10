@extends('layouts.app')

@section('title', 'Absensi - Sistem Absensi Siswa')

@section('styles')
<style>
    .camera-container {
        position: relative;
        width: 100%;
        max-width: 500px;
        height: 375px;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 10px;
        border: 2px solid #4e73df;
    }
    #video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    #canvas {
        display: none;
    }
    .camera-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 2px dashed #fff;
        box-sizing: border-box;
        pointer-events: none;
    }
    .status-card {
        text-align: center;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    .status-pending {
        background-color: #f8f9fc;
        border: 1px solid #e3e6f0;
    }
    .status-success {
        background-color: #eafaf1;
        border: 1px solid #d1f2eb;
    }
    .status-warning {
        background-color: #fef9e7;
        border: 1px solid #fcf3cf;
    }
    .status-danger {
        background-color: #fdedec;
        border: 1px solid #f5b7b1;
    }
    .location-info {
        background-color: #f8f9fc;
        padding: 1rem;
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
            @if(isset($attendance) && $attendance)
                @if($attendance->check_in_time && $attendance->check_out_time)
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="status-card status-success">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h4>Absensi Hari Ini Selesai</h4>
                                <p>Anda telah melakukan check-in dan check-out hari ini.</p>
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <h5>Check-In</h5>
                                        <p class="attendance-time">{{ $attendance->check_in_time->format('H:i:s') }}</p>
                                        <p><i class="fas fa-map-marker-alt me-2"></i> {{ $attendance->check_in_latitude }}, {{ $attendance->check_in_longitude }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Check-Out</h5>
                                        <p class="attendance-time">{{ $attendance->check_out_time->format('H:i:s') }}</p>
                                        <p><i class="fas fa-map-marker-alt me-2"></i> {{ $attendance->check_out_latitude }}, {{ $attendance->check_out_longitude }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($attendance->check_in_time)
                    <!-- Check-Out Form -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Check-Out</h6>
                        </div>
                        <div class="card-body">
                            <div class="status-card status-warning mb-4">
                                <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                                <h4>Check-In Selesai</h4>
                                <p>Anda telah melakukan check-in pada {{ $attendance->check_in_time->format('H:i:s') }}.</p>
                                <p>Silahkan lakukan check-out sebelum jam {{ $settings->check_out_end }}.</p>
                                <p class="attendance-time" id="currentTime">00:00:00</p>
                            </div>
                            
                            <form id="checkoutForm" action="{{ route('student.attendance.check-out') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="camera-container mb-4">
                                    <video id="video-checkout" autoplay></video>
                                    <canvas id="canvas-checkout"></canvas>
                                    <div class="camera-overlay"></div>
                                </div>
                                
                                <input type="hidden" name="face_image" id="photo-checkout">
                                <input type="hidden" name="latitude" id="latitude-checkout">
                                <input type="hidden" name="longitude" id="longitude-checkout">
                                
                                <div class="location-info mb-4">
                                    <h5><i class="fas fa-map-marker-alt me-2"></i> Informasi Lokasi</h5>
                                    <p id="locationStatus-checkout">Mendapatkan lokasi...</p>
                                    <p id="locationCoords-checkout"></p>
                                    <p id="locationDistance-checkout"></p>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" id="checkoutBtn" class="btn btn-success btn-lg" disabled>
                                        <i class="fas fa-sign-out-alt me-2"></i> Check-Out
                                    </button>
                                </div>
                            </form>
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
                            <i class="fas fa-user-clock fa-3x text-primary mb-3"></i>
                            <h4>Absensi Hari Ini</h4>
                            <p>Silahkan lakukan check-in sebelum jam {{ $settings->check_in_end }}.</p>
                            <p>Check-In: {{ $settings->check_in_start }} - {{ $settings->check_in_end }}</p>
                            <p>Check-Out: {{ $settings->check_out_start }} - {{ $settings->check_out_end }}</p>
                            <p class="attendance-time" id="currentTime">00:00:00</p>
                        </div>
                        
                        <form id="checkinForm" action="{{ route('student.attendance.check-in') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="camera-container mb-4">
                                <video id="video-checkin" autoplay></video>
                                <canvas id="canvas-checkin"></canvas>
                                <div class="camera-overlay"></div>
                            </div>
                            
                            <input type="hidden" name="face_image" id="photo-checkin">
                            <input type="hidden" name="latitude" id="latitude-checkin">
                            <input type="hidden" name="longitude" id="longitude-checkin">
                            
                            <div class="location-info mb-4">
                                <h5><i class="fas fa-map-marker-alt me-2"></i> Informasi Lokasi</h5>
                                <p id="locationStatus-checkin">Mendapatkan lokasi...</p>
                                <p id="locationCoords-checkin"></p>
                                <p id="locationDistance-checkin"></p>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" id="checkinBtn" class="btn btn-primary btn-lg" disabled>
                                    <i class="fas fa-sign-in-alt me-2"></i> Check-In
                                </button>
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
    // Current Time Display
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID');
        document.getElementById('currentTime').textContent = timeString;
    }
    
    setInterval(updateTime, 1000);
    updateTime();
    
    // Camera Functions
    document.addEventListener('DOMContentLoaded', function() {
        // Assign unique IDs to elements if multiple elements with the same ID are found
        function assignUniqueIds() {
            const elements = {
                video: document.querySelectorAll('video'),
                canvas: document.querySelectorAll('canvas'),
                photo: document.querySelectorAll('input[name="face_image"]'),
                latitude: document.querySelectorAll('input[name="latitude"]'),
                longitude: document.querySelectorAll('input[name="longitude"]')
            };
            
            // If we have multiple elements with the same base ID, assign unique IDs
            if (elements.video.length > 1) {
                elements.video.forEach((el, i) => {
                    if (!el.id.includes('-')) {
                        el.id = `video-${i === 0 ? 'checkin' : 'checkout'}`;
                    }
                });
                
                elements.canvas.forEach((el, i) => {
                    if (!el.id.includes('-')) {
                        el.id = `canvas-${i === 0 ? 'checkin' : 'checkout'}`;
                    }
                });
                
                elements.photo.forEach((el, i) => {
                    if (!el.id.includes('-')) {
                        el.id = `photo-${i === 0 ? 'checkin' : 'checkout'}`;
                    }
                });
                
                elements.latitude.forEach((el, i) => {
                    if (!el.id.includes('-')) {
                        el.id = `latitude-${i === 0 ? 'checkin' : 'checkout'}`;
                    }
                });
                
                elements.longitude.forEach((el, i) => {
                    if (!el.id.includes('-')) {
                        el.id = `longitude-${i === 0 ? 'checkin' : 'checkout'}`;
                    }
                });
            }
        }
        
        // Call the function to assign unique IDs
        assignUniqueIds();
        
        // Initialize camera for check-in
        if (document.getElementById('video-checkin')) {
            initCamera('checkin');
        }
        
        // Initialize camera for check-out
        if (document.getElementById('video-checkout')) {
            initCamera('checkout');
        }
        
        function initCamera(type) {
            const video = document.getElementById(`video-${type}`);
            const canvas = document.getElementById(`canvas-${type}`);
            const photo = document.getElementById(`photo-${type}`);
            const submitBtn = document.getElementById(`${type}Btn`);
            
            // Get access to the camera
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(function(stream) {
                        video.srcObject = stream;
                        video.play();
                    })
                    .catch(function(err) {
                        console.log("An error occurred: " + err);
                        alert("Tidak dapat mengakses kamera. Pastikan kamera Anda aktif dan izin diberikan.");
                    });
            }
            
            // Capture photo when video is clicked
            video.addEventListener('click', function() {
                const context = canvas.getContext('2d');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                const data = canvas.toDataURL('image/png');
                photo.value = data;
                
                // Check if location is valid to enable submit button
                checkSubmitButton(type);
            });
        }
        
        // Geolocation Functions
        const schoolLatitude = {{ $settings->location_latitude ?? 0 }};
        const schoolLongitude = {{ $settings->location_longitude ?? 0 }};
        const allowedRadius = {{ $settings->radius_meters ?? 100 }};
        
        function getLocation(type) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => handlePosition(position, type),
                    error => handleLocationError(error, type),
                    { enableHighAccuracy: true }
                );
            } else {
                document.getElementById(`locationStatus-${type}`).textContent = "Geolokasi tidak didukung oleh browser ini.";
            }
        }
        
        function handlePosition(position, type) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            
            document.getElementById(`latitude-${type}`).value = latitude;
            document.getElementById(`longitude-${type}`).value = longitude;
            
            document.getElementById(`locationStatus-${type}`).innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Lokasi berhasil didapatkan</span>';
            document.getElementById(`locationCoords-${type}`).textContent = `Koordinat: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
            
            // Calculate distance from school
            const distance = calculateDistance(latitude, longitude, schoolLatitude, schoolLongitude);
            document.getElementById(`locationDistance-${type}`).textContent = `Jarak dari sekolah: ${distance.toFixed(2)} meter`;
            
            // Check if within allowed radius
            if (distance <= allowedRadius) {
                document.getElementById(`locationDistance-${type}`).innerHTML += ' <span class="text-success"><i class="fas fa-check-circle"></i> Dalam radius yang diizinkan</span>';
            } else {
                document.getElementById(`locationDistance-${type}`).innerHTML += ' <span class="text-danger"><i class="fas fa-times-circle"></i> Di luar radius yang diizinkan</span>';
            }
            
            // Check if photo is captured to enable submit button
            checkSubmitButton(type);
        }
        
        function handleLocationError(error, type) {
            let message = "";
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message = "Izin akses lokasi ditolak.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    message = "Informasi lokasi tidak tersedia.";
                    break;
                case error.TIMEOUT:
                    message = "Waktu permintaan lokasi habis.";
                    break;
                case error.UNKNOWN_ERROR:
                    message = "Terjadi kesalahan yang tidak diketahui.";
                    break;
            }
            document.getElementById(`locationStatus-${type}`).innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-circle"></i> ${message}</span>`;
        }
        
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3; // Earth's radius in meters
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lon2 - lon1) * Math.PI / 180;
            
            const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                    Math.cos(φ1) * Math.cos(φ2) *
                    Math.sin(Δλ/2) * Math.sin(Δλ/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            
            return R * c; // Distance in meters
        }
        
        function checkSubmitButton(type) {
            const photo = document.getElementById(`photo-${type}`).value;
            const latitude = document.getElementById(`latitude-${type}`).value;
            const longitude = document.getElementById(`longitude-${type}`).value;
            const submitBtn = document.getElementById(`${type}Btn`);
            
            if (photo && latitude && longitude) {
                const distance = calculateDistance(
                    parseFloat(latitude),
                    parseFloat(longitude),
                    schoolLatitude,
                    schoolLongitude
                );
                
                if (distance <= allowedRadius) {
                    submitBtn.disabled = false;
                } else {
                    submitBtn.disabled = true;
                }
            } else {
                submitBtn.disabled = true;
            }
        }
        
        // Get location for check-in
        if (document.getElementById('locationStatus-checkin')) {
            getLocation('checkin');
        }
        
        // Get location for check-out
        if (document.getElementById('locationStatus-checkout')) {
            getLocation('checkout');
        }
    });
</script>
@endsection