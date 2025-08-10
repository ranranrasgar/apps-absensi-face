<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function adminIndex(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();
        $attendances = Attendance::with('student')
            ->whereDate('date', $date)
            ->paginate(15);
            
        return view('admin.attendance.index', compact('attendances', 'date'));
    }

    /**
     * Display attendance form for student.
     */
    public function studentForm()
    {
        $student = Auth::user()->student;
        $settings = AttendanceSetting::where('is_active', true)->first();
        $today = Carbon::today()->toDateString();
        $attendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        return view('student.attendance.form', compact('student', 'settings', 'attendance'));
    }

    /**
     * Process student attendance check-in.
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'face_image' => 'required|string', // Base64 encoded image
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = Auth::user();
        $student = $user->student;
        $settings = AttendanceSetting::where('is_active', true)->first();
        $now = Carbon::now();
        $today = $now->toDateString();

        // Check if already checked in today
        $attendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if ($attendance && $attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi masuk hari ini.'
            ]);
        }

        // Check time validity
        $checkInStart = Carbon::parse($settings->check_in_start);
        $checkInEnd = Carbon::parse($settings->check_in_end);

        if ($now->lt($checkInStart) || $now->gt($checkInEnd)) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absensi masuk tidak valid. Waktu absensi: ' . 
                    $checkInStart->format('H:i') . ' - ' . $checkInEnd->format('H:i')
            ]);
        }

        // Check location validity
        $distance = $this->calculateDistance(
            $request->latitude, 
            $request->longitude, 
            $settings->location_latitude, 
            $settings->location_longitude
        );

        if ($distance > $settings->radius_meters) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar radius absensi. Jarak Anda: ' . 
                    round($distance) . ' meter, Radius yang diizinkan: ' . $settings->radius_meters . ' meter'
            ]);
        }

        // Verify face
        $faceVerified = $this->verifyFace($request->face_image, $student->face_data);
        
        if (!$faceVerified) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi wajah gagal. Pastikan wajah Anda terlihat jelas.'
            ]);
        }

        // Save face image
        $image = $request->face_image;
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'checkin_' . $student->id . '_' . time() . '.jpg';
        $imagePath = 'attendance/' . $imageName;
        Storage::disk('public')->put($imagePath, base64_decode($image));

        // Create or update attendance
        if (!$attendance) {
            $attendance = new Attendance();
            $attendance->student_id = $student->id;
            $attendance->date = $today;
            $attendance->status = 'hadir';
        }

        $attendance->check_in_time = $now->toTimeString();
        $attendance->check_in_latitude = $request->latitude;
        $attendance->check_in_longitude = $request->longitude;
        $attendance->check_in_photo = $imagePath;
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Absensi masuk berhasil pada ' . $now->format('H:i:s'),
            'attendance' => $attendance
        ]);
    }

    /**
     * Process student attendance check-out.
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'face_image' => 'required|string', // Base64 encoded image
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = Auth::user();
        $student = $user->student;
        $settings = AttendanceSetting::where('is_active', true)->first();
        $now = Carbon::now();
        $today = $now->toDateString();

        // Check if already checked in today
        $attendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan absensi masuk hari ini.'
            ]);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi pulang hari ini.'
            ]);
        }

        // Check time validity if check_out_start and check_out_end are set
        if ($settings->check_out_start && $settings->check_out_end) {
            $checkOutStart = Carbon::parse($settings->check_out_start);
            $checkOutEnd = Carbon::parse($settings->check_out_end);

            if ($now->lt($checkOutStart) || $now->gt($checkOutEnd)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu absensi pulang tidak valid. Waktu absensi: ' . 
                        $checkOutStart->format('H:i') . ' - ' . $checkOutEnd->format('H:i')
                ]);
            }
        }

        // Check location validity
        $distance = $this->calculateDistance(
            $request->latitude, 
            $request->longitude, 
            $settings->location_latitude, 
            $settings->location_longitude
        );

        if ($distance > $settings->radius_meters) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar radius absensi. Jarak Anda: ' . 
                    round($distance) . ' meter, Radius yang diizinkan: ' . $settings->radius_meters . ' meter'
            ]);
        }

        // Verify face
        $faceVerified = $this->verifyFace($request->face_image, $student->face_data);
        
        if (!$faceVerified) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi wajah gagal. Pastikan wajah Anda terlihat jelas.'
            ]);
        }

        // Save face image
        $image = $request->face_image;
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'checkout_' . $student->id . '_' . time() . '.jpg';
        $imagePath = 'attendance/' . $imageName;
        Storage::disk('public')->put($imagePath, base64_decode($image));

        // Update attendance
        $attendance->check_out_time = $now->toTimeString();
        $attendance->check_out_latitude = $request->latitude;
        $attendance->check_out_longitude = $request->longitude;
        $attendance->check_out_photo = $imagePath;
        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Absensi pulang berhasil pada ' . $now->format('H:i:s'),
            'attendance' => $attendance
        ]);
    }

    /**
     * Calculate distance between two coordinates in meters using Haversine formula.
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;
        
        return $distance;
    }

    /**
     * Verify face using face recognition.
     * This is a placeholder function that would be replaced with actual face recognition implementation.
     */
    private function verifyFace($faceImage, $storedFaceData)
    {
        // In a real implementation, this would use a face recognition library or API
        // For now, we'll just return true for demonstration purposes
        // You would replace this with actual face recognition code
        
        // Example implementation might use face-api.js on the frontend
        // or a server-side solution like AWS Rekognition, Azure Face API, etc.
        
        return true;
    }

    /**
     * Register student face data.
     */
    public function registerFace(Request $request)
    {
        $request->validate([
            'face_image' => 'required|string', // Base64 encoded image
        ]);

        $user = Auth::user();
        $student = $user->student;

        // Save face data
        // In a real implementation, this would extract facial features
        // For now, we'll just store the image as a placeholder
        $image = $request->face_image;
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'face_' . $student->id . '_' . time() . '.jpg';
        $imagePath = 'faces/' . $imageName;
        Storage::disk('public')->put($imagePath, base64_decode($image));

        // Update student record with face data
        $student->face_data = $imagePath;
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Data wajah berhasil didaftarkan.'
        ]);
    }

    /**
     * Display student attendance history.
     */
    public function studentHistory(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;
        
        $month = $request->month ?? Carbon::now()->month;
        $year = $request->year ?? Carbon::now()->year;
        
        $attendances = Attendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get();
            
        return view('student.attendance.history', compact('attendances', 'month', 'year'));
    }

    /**
     * Generate attendance report for admin.
     */
    public function report(Request $request)
    {
        $month = $request->month ?? Carbon::now()->month;
        $year = $request->year ?? Carbon::now()->year;
        $rombelId = $request->rombel_id;
        
        $query = Attendance::with('student')
            ->whereYear('date', $year)
            ->whereMonth('date', $month);
            
        if ($rombelId) {
            $query->whereHas('student', function($q) use ($rombelId) {
                $q->where('rombel_id', $rombelId);
            });
        }
        
        $attendances = $query->get();
        
        // Group by student and date for report
        $report = [];
        foreach ($attendances as $attendance) {
            $studentId = $attendance->student_id;
            $date = Carbon::parse($attendance->date)->day;
            
            if (!isset($report[$studentId])) {
                $report[$studentId] = [
                    'student' => $attendance->student,
                    'dates' => array_fill(1, Carbon::create($year, $month)->daysInMonth, null)
                ];
            }
            
            $report[$studentId]['dates'][$date] = $attendance->status;
        }
        
        return view('admin.attendance.report', compact('report', 'month', 'year'));
    }
}