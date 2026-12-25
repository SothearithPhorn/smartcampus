<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'name', 'description', 'lecturer_id'];

    public function lecturer() { return $this->belongsTo(Lecturer::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function students() { return $this->belongsToMany(Student::class, 'enrollments')->withTimestamps(); }
}