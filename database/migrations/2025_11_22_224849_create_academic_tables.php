<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Akademik
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name'); 
            $table->date('start_date')->nullable(); // Wajib untuk Laporan Kesantrian
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            // Koordinat Statis (Fallback jika dosen lupa GPS)
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->integer('radius_meter')->default(20);
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->integer('semester_level')->default(1);
            $table->timestamps();
        });

        // 2. Jadwal (Schedules)
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            
            $table->string('day_of_week'); 
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('quota')->default(40);
            
            // Bobot Nilai Dinamis (Dosen bisa edit)
            $table->integer('weight_assignment')->default(30);
            $table->integer('weight_mid')->default(30);
            $table->integer('weight_final')->default(40);
            
            $table->timestamps();
        });

        // Pivot: Satu jadwal bisa untuk banyak kelas
        Schema::create('classroom_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
        });

        // 3. KRS (Study Plans)
        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_remedial')->default(false); // Flag Remidi
            
            $table->timestamps();
            // Mencegah ambil jadwal double
            $table->unique(['student_id', 'schedule_id', 'semester_id']);
        });

        // 4. Nilai (Grades)
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_plan_id')->constrained()->cascadeOnDelete();
            
            $table->float('score_assignment')->nullable(); 
            $table->float('score_mid')->nullable();        
            $table->float('score_final')->nullable();      
            
            $table->float('final_score')->default(0);      
            $table->string('grade_letter')->nullable();    
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
        Schema::dropIfExists('study_plans');
        Schema::dropIfExists('classroom_schedule');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('semesters');
    }
};