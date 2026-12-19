<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | NoveLite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="/css/auth_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/auth_refresh.css')) }}" rel="stylesheet">
</head>
<body>
    @extends('layouts.layout')
    @section('content')
        <main>
            <div class="auth-wrap">
                <div class="auth-card">
                    @include('partials.auth_side', [
                        'heading' => 'Welcome back',
                        'lead' => 'Log in to pick up where you left off.',
                    ])

                    <div class="auth-form">
                        <h2>Log in</h2>
                        <p class="auth-form__sub">New here? <a href="{{ route('signup') }}">Create an account</a></p>

                        <form method="POST" action="{{ route('handleLogin') }}" novalidate>
                            @csrf

                            @if ($errors->any())
                                <div class="auth-alert" role="alert">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $errors->first() }}</span>
                                </div>
                            @endif

                            <div class="auth-field">
                                <label for="email">Email address</label>
                                <div class="auth-input @error('email') has-error @enderror">
                                    <i class="fa-regular fa-envelope"></i>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        placeholder="you@example.com" autocomplete="email" required autofocus>
                                </div>
                            </div>

                            <div class="auth-field">
                                <label for="password">Password</label>
                                <div class="auth-input @error('password') has-error @enderror">
                                    <i class="fa-solid fa-lock"></i>
                                    <input type="password" id="password" name="password" placeholder="Your password"
                                        autocomplete="current-password" required>
                                    <button type="button" class="auth-eye" data-target="password" aria-label="Show password">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <label class="auth-remember">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                <span class="auth-remember__box"><i class="fa-solid fa-check"></i></span>
                                Keep me logged in
                            </label>

                            <button type="submit" class="auth-submit">Log in</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        @include('partials.auth_script')
    @endsection
</body>
</html>
