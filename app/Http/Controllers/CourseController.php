<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'admin') {
            $courses = Course::latest()->paginate(10);
        } else {
            $courses = Course::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    // Course Search Method
    public function search(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $search = $request->query('search', '');

        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = Course::where('user_id', $user->id);
        }

        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
