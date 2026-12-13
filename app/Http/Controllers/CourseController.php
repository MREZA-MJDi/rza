<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;

class CourseController extends Controller
{
    public function index()
    {
        return view('courses.index', ['courses' => Course::published()->paginate(12)]);
    }

    public function show(Course $course)
    {
        abort_unless($course->is_published, 404);
        $course->load('lessons', 'product');

        return view('courses.show', compact('course'));
    }

    public function lesson(Course $course, string $lesson)
    {
        abort_unless($course->is_published, 404);
        $lesson = $course->lessons()->where('slug', $lesson)->firstOrFail();
        $allowed = $course->unlocked() || $lesson->is_preview;

        return view('courses.lesson', compact('course', 'lesson', 'allowed'));
    }
}
