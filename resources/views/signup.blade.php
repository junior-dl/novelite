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
                    <h1>Sign up</h1>
                    <div class="subtext">
                        Sign up for a NoveLite account to access free digital content
                        from Novel Library
                    </div>
                </div>
                <div class="right_side">
                    <h1>NoveLite Account</h1>
                    <form method="POST" action="{{ route('handleSignup') }}">
                        @csrf
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Username" required>

                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Email Address" required>

                        <label>Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="password" placeholder="Password" required>
                            <i class="fa-solid fa-eye" onclick="togglePassword()" id="toggleIcon" style="position: absolute; right: 15px; top: 55%; transform: translateY(-50%); cursor: pointer;"></i>
                        </div>

                        <label>Confirm Password</label>
                        <div class="password-container">
                            <input type="password" name="password_confirmation" id="confirm_password"  placeholder="Re-type Password" required>
                            <i class="fa-solid fa-eye" onclick="toggleConfirmPassword()" id="confirm_toggleIcon" style="position: absolute; right: 15px; top: 55%; transform: translateY(-50%); cursor: pointer;"></i>
                        </div>
                        
                        @if ($errors->has('username'))
                            <div class="error-message">
                                <p>{{ $errors->first('username') }}</p>
                            </div>
                        @elseif ($errors->has('email'))
                            <div class="error-message">
                                <p>{{ $errors->first('email') }}</p>
                            </div>
                        @elseif ($errors->has('password'))
                            <div class="error-message">
                                <p>{{ $errors->first('password') }}</p>
                            </div>
                        @elseif ($errors->has('signup'))
                            <div class="error-message">
                                <p>{{ $errors->first('signup') }}</p>
                            </div>
                        @endif

                        <button type="submit">Sign Up</button>

                        <span class="bottom-text">Already have an account? <a href="{{route('login')}}">Log In</a> here.</span>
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

        function toggleConfirmPassword() {
            const passwordField = document.getElementById("confirm_password");
            const toggleIcon = document.getElementById("confirm_toggleIcon");
            const isPassword = passwordField.type === "password";

            passwordField.type = isPassword ? "text" : "password";
            toggleIcon.classList.toggle("fa-eye");
            toggleIcon.classList.toggle("fa-eye-slash");
        }
    </script>
</body>

</html>
