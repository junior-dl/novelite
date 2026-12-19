<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account | NoveLite</title>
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
                        'heading' => 'Join NoveLite',
                        'lead' => 'A free account opens up the whole library.',
                    ])

                    <div class="auth-form">
                        <h2>Create an account</h2>
                        <p class="auth-form__sub">Already have one? <a href="{{ route('login') }}">Log in</a></p>

                        <form method="POST" action="{{ route('handleSignup') }}" novalidate>
                            @csrf

                            <div class="auth-field">
                                <label for="username">Username</label>
                                <div class="auth-input @error('username') has-error @enderror">
                                    <i class="fa-regular fa-user"></i>
                                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                                        placeholder="Pick a username" autocomplete="username" required autofocus>
                                </div>
                                @error('username') <p class="auth-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="auth-field">
                                <label for="email">Email address</label>
                                <div class="auth-input @error('email') has-error @enderror">
                                    <i class="fa-regular fa-envelope"></i>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        placeholder="you@example.com" autocomplete="email" required>
                                </div>
                                @error('email') <p class="auth-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="auth-row">
                                <div class="auth-field">
                                    <label for="password">Password</label>
                                    <div class="auth-input @error('password') has-error @enderror">
                                        <i class="fa-solid fa-lock"></i>
                                        <input type="password" id="password" name="password" placeholder="At least 6 characters"
                                            autocomplete="new-password" minlength="6" required>
                                        <button type="button" class="auth-eye" data-target="password" aria-label="Show password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <label for="password_confirmation">Confirm password</label>
                                    <div class="auth-input">
                                        <i class="fa-solid fa-lock"></i>
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            placeholder="Type it again" autocomplete="new-password" required>
                                        <button type="button" class="auth-eye" data-target="password_confirmation" aria-label="Show password">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="auth-strength" aria-live="polite">
                                <div class="auth-strength__bar"><span></span></div>
                                <p class="auth-strength__text">Use 6 or more characters. Mixing in numbers and symbols makes it stronger.</p>
                            </div>
                            @error('password') <p class="auth-error">{{ $message }}</p> @enderror
                            @error('signup') <p class="auth-error">{{ $message }}</p> @enderror

                            <button type="submit" class="auth-submit">Create account</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        @include('partials.auth_script')
    @endsection
</body>
</html>
