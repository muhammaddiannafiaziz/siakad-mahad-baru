<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $guarded = [];
    public function students() { return $this->hasMany(Student::class); }
    public function schedules() { return $this->belongsToMany(Schedule::class, 'classroom_schedule'); }
}