<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];
    protected $casts = ['dob' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function faculty() { return $this->belongsTo(Faculty::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function batch() { return $this->belongsTo(Batch::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function supervisor() { return $this->belongsTo(Supervisor::class); }
    
    public function studyPlans() { return $this->hasMany(StudyPlan::class); }
    public function academicAttendances() { return $this->hasMany(AcademicAttendance::class); }
    public function boardingAttendances() { return $this->hasMany(BoardingAttendance::class); }
}