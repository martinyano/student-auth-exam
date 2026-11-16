
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

    <h1>Course Management</h1>

    <h2>Add Course</h2>

    <form action="/courses" method="POST">
        @csrf

        Course Name:
        <input type="text" name="course_name" required>
        <br><br>

        Course Code:
        <input type="text" name="course_code" required>
        <br><br>

        <button type="submit">Add Course</button>
    </form>

    <h2>Course List</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Course Name</th>
            <th>Course Code</th>
        </tr>

        @foreach ($courses as $course)
        <tr>
            <td>{{ $course->course_name }}</td>
            <td>{{ $course->course_code }}</td>
        </tr>
        @endforeach
    </table>

    <br>

    <a href="/">Go to Student Registration</a>

</body>
</html>
