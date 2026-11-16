
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | Register</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f3f3f0;
            color: #252525;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #203b2b;
            color: white;
            padding: 25px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 26px;
        }

        header p {
            margin: 0;
            font-size: 14px;
            letter-spacing: 1px;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 600px;
            border: 2px solid #203b2b;
            background-color: white;
        }

        .register-header {
            background-color: #203b2b;
            color: white;
            padding: 25px 30px;
        }

        .register-header h2 {
            margin: 0 0 10px;
            font-size: 30px;
        }

        .register-header p {
            margin: 0;
            color: #e0e0e0;
        }

        .register-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #999;
            font-size: 16px;
            background-color: white;
        }

        input:focus {
            outline: 2px solid #203b2b;
            border-color: #203b2b;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            background-color: #203b2b;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #31563e;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
        }

        .login-link a {
            color: #203b2b;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            background-color: #fce8e8;
            border-left: 4px solid #c62828;
            color: #a00000;
            padding: 12px;
            margin-bottom: 20px;
        }

        footer {
            border-top: 1px solid #203b2b;
            padding: 22px;
            text-align: center;
            color: #203b2b;
            letter-spacing: 3px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .register-header h2 {
                font-size: 26px;
            }

            .register-form {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>STUDENT PORTAL</h1>
        <p>STUDENT REGISTRATION SYSTEM</p>
    </header>

    <main>
        <div class="register-container">

            <div class="register-header">
                <h2>CREATE ACCOUNT</h2>
                <p>Register to access the Student Registration System.</p>
            </div>

            <div class="register-form">

                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="/register" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                            autocomplete="name"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                            autocomplete="email"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="At least 8 characters"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter your password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <button type="submit">CREATE ACCOUNT</button>
                </form>

                <div class="login-link">
                    Already have an account?
                    <a href="/login">Sign in here</a>
                </div>

            </div>
        </div>
    </main>

    <footer>
        STUDENT REGISTRATION SYSTEM · 2026
    </footer>

</body>
</html>
