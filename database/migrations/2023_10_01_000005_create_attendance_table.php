<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->time('check_in_start');
            $table->time('check_in_end');
            $table->time('check_out_start')->nullable();
            $table->time('check_out_end')->nullable();
            $table->double('location_latitude', 10, 8);
            $table->double('location_longitude', 11, 8);
            $table->integer('radius_meters')->default(100); // Radius dalam meter
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->double('check_in_latitude', 10, 8)->nullable();
            $table->double('check_in_longitude', 11, 8)->nullable();
            $table->double('check_out_latitude', 10, 8)->nullable();
            $table->double('check_out_longitude', 11, 8)->nullable();
            $table->string('check_in_photo')->nullable(); // Foto saat absen masuk
            $table->string('check_out_photo')->nullable(); // Foto saat absen pulang
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('alpha');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('attendance_settings');
    }
};