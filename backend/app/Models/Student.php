<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['user_id', 'student_code', 'phone', 'date_of_birth', 'profile_image_path'];
    protected $casts = ['date_of_birth' => 'date:Y-m-d'];

    public function user() { return $this->belongsTo(User::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function courses() { return $this->belongsToMany(Course::class, 'enrollments')->withTimestamps(); }
    public function attendances() { return $this->hasManyThrough(Attendance::class, Enrollment::class); }
}