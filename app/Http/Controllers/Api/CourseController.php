<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    // 🔹 GET semua course (dashboard)
    public function allCourses()
    {
        return response()->json([
            'data' => Course::all()
        ]);
    }

    // 🔹 GET course milik user
    public function myCourses(Request $request)
    {
        $perPage = $request->query('per_page', 3); // default 3 per halaman

        $courses = $request->user()
            ->courses()
            ->paginate($perPage);

        return response()->json([
            'data' => $courses
        ]);
    }

    // 🔹 BUY course
    public function buy(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $user = $request->user();

        // biar gak dobel
        $user->courses()->syncWithoutDetaching([$request->course_id]);

        return response()->json([
            'message' => 'Course added'
        ]);
    }

    // 🔹 DELETE (unsubscribe)
    public function remove(Request $request, $id)
    {
        $user = $request->user();
        $user->courses()->detach($id);

        return response()->json([
            'message' => 'Course removed'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'progress' => 'required|integer|min:0|max:100'
        ]);

        $request->user()->courses()->updateExistingPivot($id, [
            'progress' => $request->progress,
        ]);

        return response()->json(['message' => 'Progress updated']);
    }

    // Khusus dashboard — tanpa pagination
    public function myCoursesAll(Request $request)
    {
        return response()->json([
            'data' => $request->user()->courses
        ]);
    }
}

