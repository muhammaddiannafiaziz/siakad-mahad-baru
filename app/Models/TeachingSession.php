<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TeachingSession extends Model
{
    protected $guarded = [];
    protected $casts = ['opened_at' => 'datetime', 'closed_at' => 'datetime', 'date' => 'date'];

    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function attendances() { return $this->hasMany(AcademicAttendance::class); }
}