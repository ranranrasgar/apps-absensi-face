<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\Request;

class AttendanceSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = AttendanceSetting::first();
        return view('admin.attendance-settings.index', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'check_in_start' => 'required',
            'check_in_end' => 'required',
            'check_out_start' => 'nullable',
            'check_out_end' => 'nullable',
            'location_latitude' => 'required|numeric',
            'location_longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10|max:1000',
            'is_active' => 'boolean',
        ]);

        $settings = AttendanceSetting::first();
        
        if (!$settings) {
            $settings = new AttendanceSetting();
        }

        $settings->check_in_start = $request->check_in_start;
        $settings->check_in_end = $request->check_in_end;
        $settings->check_out_start = $request->check_out_start;
        $settings->check_out_end = $request->check_out_end;
        $settings->location_latitude = $request->location_latitude;
        $settings->location_longitude = $request->location_longitude;
        $settings->radius_meters = $request->radius_meters;
        $settings->is_active = $request->has('is_active');
        $settings->save();

        return redirect()->route('admin.attendance-settings.index')
            ->with('success', 'Pengaturan absensi berhasil diperbarui.');
    }
}