
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

    <h1>Welcome Back!</h1>
    <p>Please log in to continue.</p>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <div>
            <label>Email Address</label><br>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
            >
        </div>

        <br>

        <div>
            <label>Password</label><br>
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >
        </div>

        <br>

        <button type="submit">Log In</button>
    </form>

    <p>Don't have an account?
        <a href="/register">Register here</a>
    </p>

</body>
</html>
