<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];
    
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function studyPlans() { return $this->hasMany(StudyPlan::class); }
}