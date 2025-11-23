<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BoardingActivity extends Model
{
    protected $guarded = [];
    public function attendances() { return $this->hasMany(BoardingAttendance::class, 'activity_id'); }
}