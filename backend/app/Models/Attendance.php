<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['enrollment_id', 'attendance_date', 'session_number', 'status'];
    protected $casts = ['attendance_date' => 'date:Y-m-d'];

    public function enrollment() { return $this->belongsTo(Enrollment::class); }
}