<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiStudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_perform_student_crud(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $department = Department::create(['name' => 'Engineering']);

        $this->withToken($token)->postJson('/api/students', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'department_id' => $department->id,
        ])->assertCreated()
            ->assertJsonPath('message', 'Student created successfully.')
            ->assertJsonPath('data.name', 'Jane Doe');

        $student = Student::where('email', 'jane@example.com')->firstOrFail();

        $this->withToken($token)->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.department.name', 'Engineering');

        $this->withToken($token)->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.email', 'jane@example.com');

        $this->withToken($token)->putJson("/api/students/{$student->id}", [
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'department_id' => $department->id,
        ])->assertOk()
            ->assertJsonPath('message', 'Student updated successfully.')
            ->assertJsonPath('data.name', 'Jane Smith');

        $this->withToken($token)->deleteJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_authenticated_user_can_enroll_student_and_save_profile(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $department = Department::create(['name' => 'Engineering']);
        $course = Course::create([
            'course_name' => 'Computer Science',
            'course_code' => 'CS101',
        ]);
        $student = Student::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'department_id' => $department->id,
        ]);

        $this->withToken($token)->postJson("/api/students/{$student->id}/enroll", [
            'course_id' => $course->id,
        ])->assertOk()
            ->assertJsonPath('message', 'Student enrolled in course successfully.')
            ->assertJsonPath('data.courses.0.course_code', 'CS101');

        $this->withToken($token)->postJson("/api/students/{$student->id}/profile", [
            'address' => '123 Main Street',
            'phone' => '555-0100',
        ])->assertOk()
            ->assertJsonPath('message', 'Student profile saved successfully.')
            ->assertJsonPath('data.address', '123 Main Street');

        $this->assertDatabaseHas('profiles', [
            'student_id' => $student->id,
            'phone' => '555-0100',
        ]);
        $this->assertDatabaseHas('course_student', [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_authenticated_user_can_list_and_create_reference_data(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withToken($token)->postJson('/api/departments', [
            'name' => 'Engineering',
        ])->assertCreated()
            ->assertJsonPath('message', 'Department created successfully.')
            ->assertJsonPath('data.name', 'Engineering');

        $this->withToken($token)->getJson('/api/departments')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)->postJson('/api/courses', [
            'course_name' => 'Computer Science',
            'course_code' => 'CS101',
        ])->assertCreated()
            ->assertJsonPath('message', 'Course created successfully.')
            ->assertJsonPath('data.course_code', 'CS101');

        $this->withToken($token)->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_unauthenticated_user_cannot_perform_student_crud(): void
    {
        $this->getJson('/api/students')->assertUnauthorized();
        $this->postJson('/api/students', [])->assertUnauthorized();
        $this->getJson('/api/departments')->assertUnauthorized();
        $this->getJson('/api/courses')->assertUnauthorized();
    }
}
