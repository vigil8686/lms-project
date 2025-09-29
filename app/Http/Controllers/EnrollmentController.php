<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function enroll(Course $course)
    {
        $user = Auth::user();
        $user->courses()->attach($course->id); // Assume payment is successful

        return redirect()->route('courses.my')->with('success', 'Enrolled successfully!');
    }

    public function myCourses()
    {
        $courses = Auth::user()->courses;
        return view('courses.my', compact('courses'));
    }
}

