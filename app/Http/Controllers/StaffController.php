<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staffs = Staff::paginate(10);
        return view('admin.staff.index', compact('staffs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'nullable|string|unique:staff,nip',
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'gender' => 'required|in:L,P',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'position' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $request->full_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'staff',
            ]);

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('staff', 'public');
            }

            // Create staff
            $staff = Staff::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'full_name' => $request->full_name,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
                'position' => $request->position,
                'photo' => $photoPath,
            ]);

            DB::commit();

            return redirect()->route('admin.staff.index')
                ->with('success', 'Staff berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        $staff->load('user');
        return view('admin.staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
        $staff->load('user');
        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'nip' => 'nullable|string|unique:staff,nip,' . $staff->id,
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $staff->user_id,
            'password' => 'nullable|string|min:8',
            'gender' => 'required|in:L,P',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'position' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Update user
            $user = User::find($staff->user_id);
            $user->name = $request->full_name;
            $user->email = $request->email;
            
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            
            $user->save();

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($staff->photo) {
                    Storage::disk('public')->delete($staff->photo);
                }
                $photoPath = $request->file('photo')->store('staff', 'public');
                $staff->photo = $photoPath;
            }

            // Update staff
            $staff->nip = $request->nip;
            $staff->full_name = $request->full_name;
            $staff->gender = $request->gender;
            $staff->phone = $request->phone;
            $staff->address = $request->address;
            $staff->position = $request->position;
            $staff->save();

            DB::commit();

            return redirect()->route('admin.staff.index')
                ->with('success', 'Data staff berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        DB::beginTransaction();

        try {
            // Delete photo if exists
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            // Delete user (will cascade delete staff due to foreign key constraint)
            User::destroy($staff->user_id);

            DB::commit();

            return redirect()->route('admin.staff.index')
                ->with('success', 'Staff berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}