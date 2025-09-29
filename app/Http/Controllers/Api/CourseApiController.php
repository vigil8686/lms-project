<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = Course::withCount('students')->get()->map(function ($course) use ($user) {
            return [
                'title' => $course->title,
                'price' => $course->price,
                'enrolled_students' => $course->students_count,
                'is_enrolled' => $course->students->contains($user->id),
            ];
        });

        return response()->json($courses);
    }
}
