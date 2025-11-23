<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StudyPlan extends Model
{
    protected $guarded = [];
    protected $casts = ['is_remedial' => 'boolean'];

    public function student() { return $this->belongsTo(Student::class); }
    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function semester() { return $this->belongsTo(Semester::class); }
    public function grade() { return $this->hasOne(Grade::class); }
}