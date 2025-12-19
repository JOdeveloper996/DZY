<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;   // <-- REQUIRED
use Illuminate\Http\Request;
use Illuminate\Support\Str; // <-- Added to use Str::slug

class CourseController extends Controller
{
    /**
     * Display a listing of the resource (Courses Index Page).
     */
public function index()
{
    $courses = Course::paginate(12);
    return view('courses', compact('courses'));
}

public function show(Course $course)
{
    return view('courses.show', compact('courses'));
}
    public function create()
    {
        return view('courses.create'); // Added view return for completeness
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate incoming form data
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'nullable|string|max:100',
            'duration'      => 'nullable|integer',
            'icon'          => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        // Upload icon if provided
        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')->store('icons', 'public');
        }

        // Generate slug automatically
        $validated['slug'] = Str::slug($validated['name']);

        // Create the course
        Course::create($validated);

        return redirect()
            ->route('course.index')
            ->with('success', 'Course created successfully!');
    }


    public function edit(Course $course)
    {
        return view('courses.edit', compact('course')); // Added view return for completeness
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        // Your validation and update logic goes here...
        // $course->update($validated_data);
        
        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}