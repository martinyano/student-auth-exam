
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration System</title>
</head>
<body>

    <h1>Student Registration System</h1>

    <h2>Add Student</h2>

    <form action="/students" method="POST">
        @csrf

        <label>Student Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Department:</label>
        <select name="department_id" required>
            @foreach($departments as $department)
                <option value="{{ $department->id }}">
                    {{ $department->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Add Student</button>
    </form>

    <hr>

    <h2>Add Student Profile</h2>

    <form action="/profiles" method="POST">
        @csrf

        <label>Student:</label>
        <select name="student_id" required>
            @foreach($students as $student)
                @if(!$student->profile)
                    <option value="{{ $student->id }}">
                        {{ $student->name }}
                    </option>
                @endif
            @endforeach
        </select>

        <br><br>

        <label>Address:</label>
        <input type="text" name="address" required>

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" required>

        <br><br>

        <button type="submit">Add Profile</button>
    </form>

    <hr>

    <h2>Enroll Student in a Course</h2>

    <form action="/enroll" method="POST">
        @csrf

        <label>Student:</label>
        <select name="student_id" required>
            @foreach($students as $student)
                <option value="{{ $student->id }}">
                    {{ $student->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Course:</label>
        <select name="course_id" required>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">
                    {{ $course->course_name }} ({{ $course->course_code }})
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Enroll Student</button>
    </form>

    <hr>

    <h2>Student List</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Courses</th>
        </tr>

        @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->department->name }}</td>

            <td>
                {{ $student->profile->address ?? 'No Profile' }}
            </td>

            <td>
                {{ $student->profile->phone ?? 'No Profile' }}
            </td>

            <td>
                @foreach($student->courses as $course)
                    {{ $course->course_name }} ({{ $course->course_code }})<br>
                @endforeach
            </td>
        </tr>
        @endforeach
    </table>

    <br>

    <a href="/courses">Manage Courses</a>

    <hr>

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
