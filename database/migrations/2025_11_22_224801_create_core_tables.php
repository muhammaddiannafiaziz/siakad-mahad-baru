<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Users (Pusat Login & SSO)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique(); // NIM / NIP
            $table->string('email')->unique()->nullable();
            $table->string('password'); // Hash Bcrypt
            
            // Role & SSO
            $table->string('role_type')->default('student'); // student, lecturer, supervisor, admin
            $table->string('sso_provider')->nullable(); 
            $table->string('sso_id')->nullable(); 
            
            $table->string('avatar_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Master Data
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); 
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique(); 
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); 
            $table->year('year'); 
            $table->timestamps();
        });

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); 
            $table->string('name'); 
            $table->integer('capacity')->default(30);
            $table->timestamps();
        });

        // 3. Profil Dosen
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nip')->nullable()->unique();
            $table->string('name_with_titles'); 
            $table->enum('gender', ['L', 'P'])->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        // 4. Profil Pembina (Musyrif)
        Schema::create('supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('employee_id')->nullable(); 
            $table->string('name');
            $table->enum('gender', ['L', 'P']); 
            $table->string('phone')->nullable();
            $table->string('assigned_area')->nullable(); 
            $table->timestamps();
        });

        // 5. Profil Santri
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Relasi Akademik
            $table->foreignId('faculty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            
            // Relasi Pembina
            $table->foreignId('supervisor_id')->nullable()->constrained('supervisors')->nullOnDelete();

            // Biodata
            $table->string('nim')->unique();
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->string('pob')->nullable(); 
            $table->date('dob')->nullable();   
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('supervisors');
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
        Schema::dropIfExists('users');
    }
};