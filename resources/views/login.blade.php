<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <!--CSS for login/signup pages -->
    <link href="/css/authentication.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="auth_container">
                <div class="authentication_section">
                    <div class="left_side">
                        <h1>Login</h1>
                        <div class="subtext">
                            Log In to your NoveLite account to access free digital content
                            from Novel Library
                        </div>
                    </div>
                    <div class="right_side">
                        <h1>NoveLite Account</h1>
                        <form method="POST" action="{{ route('handleLogin') }}">
                            @csrf
                            <label>Email Address </label>
                            <input type="email" name="email" placeholder="Email Address">

                            <label>Password </label>
                            <div class="password-container">
                                <input type="password" name="password" id="password" placeholder="Password">
                                <i class="fa-solid fa-eye" onclick="togglePassword()" id="toggleIcon" style="position: absolute; right: 15px; top: 55%; transform: translateY(-50%); cursor: pointer;"></i>
                            </div>

                            @if ($errors->has('email'))
                                <div class="error-message">
                                    <p>{{ $errors->first('email') }}</p>
                                </div>
                            @elseif ($errors->has('password'))
                                <div class="error-message">
                                    <p>{{ $errors->first('password') }}</p>
                                </div>
                            @elseif ($errors->has('login'))
                                <div class="error-message">
                                    <p>{{ $errors->first('login') }}</p>
                                </div>
                            @endif

                            <button type="submit">Log In </button>

                            <span class="bottom-text">Don't have an account? <a href="{{route('signup')}}"> Sign up</a> now.</span>
                        </form>
                    </div>
                </div>    
            </div>
        </main>
    @endsection

    <!--JavaScript for password visibility -->
    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");
            const isPassword = passwordField.type === "password";

            passwordField.type = isPassword ? "text" : "password";
            toggleIcon.classList.toggle("fa-eye");
            toggleIcon.classList.toggle("fa-eye-slash");
        }
    </script>
</body>

</html>
