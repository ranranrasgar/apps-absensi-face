<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Rombel;
use App\Models\Staff;
use App\Models\AttendanceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function adminDashboard()
    {
        // Get counts for dashboard stats
        $studentCount = Student::count();
        $rombelCount = Rombel::count();
        $staffCount = Staff::count();
        
        // Get today's attendance stats
        $today = Carbon::today()->toDateString();
        $todayAttendanceCount = Attendance::whereDate('date', $today)->count();
        $todayPresentCount = Attendance::whereDate('date', $today)->where('status', 'hadir')->count();
        $todayAbsentCount = Attendance::whereDate('date', $today)->where('status', 'alpha')->count();
        $todayLeaveCount = Attendance::whereDate('date', $today)->whereIn('status', ['izin', 'sakit'])->count();
        
        // Get monthly attendance stats
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $daysInMonth = Carbon::now()->daysInMonth;
        
        $monthlyStats = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($currentYear, $currentMonth, $day)->toDateString();
            $presentCount = Attendance::whereDate('date', $date)->where('status', 'hadir')->count();
            $monthlyStats[] = [
                'date' => $day,
                'count' => $presentCount
            ];
        }
        
        // Get attendance settings
        $settings = AttendanceSetting::first();
        
        return view('admin.dashboard', compact(
            'studentCount', 
            'rombelCount', 
            'staffCount', 
            'todayAttendanceCount',
            'todayPresentCount',
            'todayAbsentCount',
            'todayLeaveCount',
            'monthlyStats',
            'settings'
        ));
    }

    /**
     * Display student dashboard.
     */
    public function studentDashboard()
    {
        $user = Auth::user();
        $student = $user->student;
        
        // Get today's attendance
        $today = Carbon::today()->toDateString();
        $todayAttendance = Attendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();
        
        // Get attendance settings
        $settings = AttendanceSetting::first();
        
        // Get recent attendance history
        $recentAttendances = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();
        
        // Get monthly attendance stats
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $monthlyAttendances = Attendance::where('student_id', $student->id)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->get();
        
        $presentCount = $monthlyAttendances->where('status', 'hadir')->count();
        $absentCount = $monthlyAttendances->where('status', 'alpha')->count();
        $leaveCount = $monthlyAttendances->whereIn('status', ['izin', 'sakit'])->count();
        
        return view('student.dashboard', compact(
            'student', 
            'todayAttendance', 
            'settings', 
            'recentAttendances',
            'presentCount',
            'absentCount',
            'leaveCount'
        ));
    }
}