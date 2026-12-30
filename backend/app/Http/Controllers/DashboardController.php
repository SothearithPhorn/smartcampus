<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = match ($user->role) {
            'admin' => [
                'Students' => Student::count(),
                'Lecturers' => Lecturer::count(),
                'Courses' => Course::count(),
            ],
            'lecturer' => [
                'My courses' => $user->lecturer->courses()->count(),
                'My students' => Enrollment::whereIn('course_id', $user->lecturer->courses()->select('id'))
                    ->distinct()->count('student_id'),
            ],
            'student' => [
                'My courses' => $user->student->enrollments()->count(),
                'Present' => $user->student->attendances()->where('status', 'present')->count(),
                'Absent' => $user->student->attendances()->where('status', 'absent')->count(),
            ],
        };

        return response()->json(['stats' => $stats]);
    }
}