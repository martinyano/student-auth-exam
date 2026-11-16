<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
</head>
<body>

    <h1>Department Registration</h1>

    <h2>Add Department</h2>

    <form action="/departments" method="POST">
        @csrf

        <label>Department Name:</label>
        <input type="text" name="name" required>

        <button type="submit">Add Department</button>
    </form>

    <h2>Department List</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Department Name</th>
        </tr>

        @foreach($departments as $department)
        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->name }}</td>
        </tr>
        @endforeach
    </table>

    <br>

    <a href="/">Go to Student Registration</a>

</body>
</html>