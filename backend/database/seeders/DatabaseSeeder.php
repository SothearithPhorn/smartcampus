<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'System Admin', 'email' => 'admin@smartcampus.test', 'password' => 'password', 'role' => 'admin']);

        $lecturer = User::create(['name' => 'Demo Lecturer', 'email' => 'lecturer@smartcampus.test', 'password' => 'password', 'role' => 'lecturer'])
            ->lecturer()->create(['staff_code' => 'LEC001', 'department' => 'Computer Science']);

        $student = User::create(['name' => 'Demo Student', 'email' => 'student@smartcampus.test', 'password' => 'password', 'role' => 'student'])
            ->student()->create(['student_code' => 'STU001']);

        $course = Course::create(['code' => 'WEB101', 'name' => 'Web Development and Cloud Computing', 'lecturer_id' => $lecturer->id]);

        $enrollment = $student->enrollments()->create(['course_id' => $course->id]);

        $enrollment->attendances()->create(['attendance_date' => '2026-12-25', 'session_number' => 1, 'status' => 'present']);
        $enrollment->attendances()->create(['attendance_date' => '2026-12-25', 'session_number' => 2, 'status' => 'absent']);
    }
}