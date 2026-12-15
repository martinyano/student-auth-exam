<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        $students = Student::with(['department', 'profile', 'courses'])->latest()->get();

        return response()->json([
            'message' => 'Students retrieved successfully.',
            'data' => StudentResource::collection($students),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'department_id' => 'required|exists:departments,id',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully.',
            'data' => new StudentResource($student->load(['department', 'profile', 'courses'])),
        ], 201);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json([
            'message' => 'Student retrieved successfully.',
            'data' => new StudentResource($student->load(['department', 'profile', 'courses'])),
        ]);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('students', 'email')->ignore($student)],
            'department_id' => 'required|exists:departments,id',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully.',
            'data' => new StudentResource($student->load(['department', 'profile', 'courses'])),
        ]);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.',
            'data' => null,
        ]);
    }

    public function enroll(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $student->courses()->syncWithoutDetaching([$course->id]);

        return response()->json([
            'message' => 'Student enrolled in course successfully.',
            'data' => new StudentResource($student->load(['department', 'profile', 'courses'])),
        ]);
    }

    public function addProfile(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        $profile = $student->profile()->updateOrCreate(
            ['student_id' => $student->id],
            $validated
        );

        return response()->json([
            'message' => 'Student profile saved successfully.',
            'data' => [
                'id' => $profile->id,
                'student_id' => $profile->student_id,
                'address' => $profile->address,
                'phone' => $profile->phone,
            ],
        ]);
    }
}
