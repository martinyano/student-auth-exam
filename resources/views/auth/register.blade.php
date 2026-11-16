
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body>

    <h1>Create Your Account</h1>
    <p>Register to access the Student Registration System.</p>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf

        <div>
            <label>Full Name</label><br>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autocomplete="name"
            >
        </div>

        <br>

        <div>
            <label>Email Address</label><br>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
            >
        </div>

        <br>

        <div>
            <label>Password</label><br>
            <input
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <br>

        <div>
            <label>Confirm Password</label><br>
            <input
                type="password"
                name="password_confirmation"
                required
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <br>

        <button type="submit">Create Account</button>
    </form>

    <p>Already have an account?
        <a href="/login">Log in here</a>
    </p>

</body>
</html>
