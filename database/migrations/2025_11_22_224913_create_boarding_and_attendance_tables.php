<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Sesi Mengajar (Untuk Validasi GPS Dosen & Waktu)
        Schema::create('teaching_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            
            $table->integer('meeting_number'); 
            $table->date('date');
            
            // GPS Dosen saat Buka Sesi
            $table->double('latitude', 10, 8); 
            $table->double('longitude', 11, 8);
            $table->integer('radius_meter')->default(15);
            
            $table->string('session_token')->unique(); 
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            
            $table->timestamps();
        });

        // 2. Transaksi Absensi (Hybrid: Manual & QR)
        Schema::create('academic_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teaching_session_id')->nullable()->constrained()->cascadeOnDelete();
            
            $table->integer('meeting_number');
            $table->date('date');
            
            $table->enum('status', ['present', 'permission', 'sick', 'alpha'])->default('present');
            $table->enum('method', ['manual', 'qrcode'])->default('manual');
            
            $table->double('student_lat')->nullable();
            $table->double('student_lng')->nullable();
            $table->timestamp('check_in_time')->nullable();
            $table->string('device_id')->nullable();
            
            $table->timestamps();

            // PERBAIKAN: Menambahkan nama index kustom (parameter kedua)
            $table->unique(['schedule_id', 'student_id', 'meeting_number'], 'aa_unique_attendance');
        });

        // 3. Kesantrian (Pondok)
        Schema::create('boarding_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('type'); 
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('point_value')->default(1);
            $table->timestamps();
        });

        Schema::create('boarding_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained('boarding_activities')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('supervisors')->nullOnDelete();
            
            $table->date('date');
            $table->enum('status', ['present', 'permission', 'sick', 'absent'])->default('absent');
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->unique(['student_id', 'activity_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boarding_attendances');
        Schema::dropIfExists('boarding_activities');
        Schema::dropIfExists('academic_attendances');
        Schema::dropIfExists('teaching_sessions');
    }
};
