<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Rombel;
use App\Models\AttendanceSetting;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create staff user
        $staffUser = User::create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Create staff profile
        Staff::create([
            'user_id' => $staffUser->id,
            'nip' => '198501012010011001',
            'full_name' => 'Budi Santoso',
            'gender' => 'L',
            'phone' => '081234567890',
            'address' => 'Jl. Pendidikan No. 123, Jakarta',
            'position' => 'Guru Matematika',
            'photo' => null,
        ]);

        // Create rombel
        $rombel = Rombel::create([
            'name' => 'X-RPL-1',
            'level' => 'SMK',
            'grade' => 'X',
            'major' => 'Rekayasa Perangkat Lunak',
            'semester' => 1,
            'homeroom_teacher_id' => 1,
            'academic_year' => '2023/2024',
            'is_active' => true,
        ]);

        // Create student user
        $studentUser = User::create([
            'name' => 'Student',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create student profile
        Student::create([
            'user_id' => $studentUser->id,
            'rombel_id' => $rombel->id,
            'nis' => '2023001',
            'nisn' => '0012345678',
            'full_name' => 'Dewi Lestari',
            'gender' => 'P',
            'birth_place' => 'Jakarta',
            'birth_date' => '2007-05-15',
            'address' => 'Jl. Merdeka No. 45, Jakarta',
            'phone' => '081298765432',
            'parent_name' => 'Agus Lestari',
            'parent_phone' => '081387654321',
            'photo' => null,
            'face_data' => null,
            'is_active' => true,
        ]);

        // Create attendance settings
        AttendanceSetting::create([
            'check_in_start' => '07:00:00',
            'check_in_end' => '08:00:00',
            'check_out_start' => '15:00:00',
            'check_out_end' => '16:00:00',
            'location_latitude' => '-6.2088',
            'location_longitude' => '106.8456',
            'radius_meters' => 100,
            'is_active' => true,
        ]);
    }
}