<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $guarded = [];

    public function semester() { return $this->belongsTo(Semester::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function lecturer() { return $this->belongsTo(Lecturer::class); }
    public function room() { return $this->belongsTo(Room::class); }
    
    // Pivot ke Kelas
    public function classrooms() { return $this->belongsToMany(Classroom::class, 'classroom_schedule'); }
    
    public function studyPlans() { return $this->hasMany(StudyPlan::class); }
    public function teachingSessions() { return $this->hasMany(TeachingSession::class); }
}