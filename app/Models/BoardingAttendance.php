<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BoardingAttendance extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function activity() { return $this->belongsTo(BoardingActivity::class, 'activity_id'); }
    public function supervisor() { return $this->belongsTo(Supervisor::class); }
}