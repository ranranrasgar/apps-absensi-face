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
        Schema::create('rombel', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('level', ['SMP', 'SMK']);
            $table->string('grade'); // Tingkatan (7, 8, 9 untuk SMP atau 10, 11, 12 untuk SMK)
            $table->string('major')->nullable(); // Jurusan (untuk SMK)
            $table->string('semester');
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('staff')->onDelete('set null');
            $table->string('academic_year');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rombel');
    }
};