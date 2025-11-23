<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AcademicAttendance extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date', 'check_in_time' => 'datetime'];

    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function teachingSession() { return $this->belongsTo(TeachingSession::class); }
}