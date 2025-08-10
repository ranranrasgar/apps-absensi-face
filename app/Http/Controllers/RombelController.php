<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Staff;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rombels = Rombel::with('homeroomTeacher')->paginate(10);
        return view('admin.rombel.index', compact('rombels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $staff = Staff::all();
        return view('admin.rombel.create', compact('staff'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:SMP,SMK',
            'grade' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'semester' => 'required|string|max:255',
            'homeroom_teacher_id' => 'nullable|exists:staff,id',
            'academic_year' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        Rombel::create([
            'name' => $request->name,
            'level' => $request->level,
            'grade' => $request->grade,
            'major' => $request->major,
            'semester' => $request->semester,
            'homeroom_teacher_id' => $request->homeroom_teacher_id,
            'academic_year' => $request->academic_year,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rombel $rombel)
    {
        $rombel->load(['homeroomTeacher', 'students']);
        return view('admin.rombel.show', compact('rombel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rombel $rombel)
    {
        $staff = Staff::all();
        return view('admin.rombel.edit', compact('rombel', 'staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rombel $rombel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:SMP,SMK',
            'grade' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'semester' => 'required|string|max:255',
            'homeroom_teacher_id' => 'nullable|exists:staff,id',
            'academic_year' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $rombel->update([
            'name' => $request->name,
            'level' => $request->level,
            'grade' => $request->grade,
            'major' => $request->major,
            'semester' => $request->semester,
            'homeroom_teacher_id' => $request->homeroom_teacher_id,
            'academic_year' => $request->academic_year,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rombel $rombel)
    {
        // Check if there are students in this rombel
        if ($rombel->students()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Rombel tidak dapat dihapus karena masih memiliki siswa.');
        }

        $rombel->delete();

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil dihapus.');
    }
}