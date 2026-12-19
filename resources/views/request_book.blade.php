<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Book | NoveLite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="/css/auth_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/auth_refresh.css')) }}" rel="stylesheet">
    <link href="/css/pages_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/pages_refresh.css')) }}" rel="stylesheet">
</head>
<body>
    @extends('layouts.layout')
    @section('content')
        <main>
            <div class="auth-wrap">
                <div class="auth-card">
                    {{-- Left: why request --}}
                    <div class="auth-side">
                        <div class="rq-badge" aria-hidden="true"><i class="fa-solid fa-book-medical"></i></div>
                        <h1>Help us grow the shelves</h1>
                        <p class="auth-side__lead">Can't find a book? Tell us what you'd love to read and we'll try to add it.</p>
                        <ul class="auth-perks">
                            <li><i class="fa-solid fa-scroll"></i> We look for free copies on Project Gutenberg and the Internet Archive</li>
                            <li><i class="fa-solid fa-magnifying-glass"></i> <span><a href="{{ route('advancedSearch') }}">Search first</a> in case it's already here</span></li>
                            <li><i class="fa-solid fa-envelope-open-text"></i> We'll email you if it gets added</li>
                        </ul>
                    </div>

                    {{-- Right: form --}}
                    <div class="auth-form">
                        <h2>Request a book</h2>
                        <p class="auth-form__sub">Fields marked <span class="rq-req">*</span> are required.</p>

                        @if (session('success'))
                            <div class="rq-success" role="status">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('book.request') }}" novalidate>
                            @csrf

                            <div class="auth-field">
                                <label for="title">Book title <span class="rq-req">*</span></label>
                                <div class="auth-input @error('title') has-error @enderror">
                                    <i class="fa-solid fa-book"></i>
                                    <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Pride and Prejudice" required>
                                </div>
                                @error('title') <p class="auth-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="auth-row">
                                <div class="auth-field">
                                    <label for="author">Author <span class="rq-req">*</span></label>
                                    <div class="auth-input @error('author') has-error @enderror">
                                        <i class="fa-solid fa-feather"></i>
                                        <input id="author" type="text" name="author" value="{{ old('author') }}" placeholder="e.g. Jane Austen" required>
                                    </div>
                                    @error('author') <p class="auth-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="genre">Genre <span class="rq-req">*</span></label>
                                    <div class="auth-input @error('genre') has-error @enderror">
                                        <i class="fa-solid fa-tag"></i>
                                        <input id="genre" type="text" name="genre" value="{{ old('genre') }}" list="rq-genres" placeholder="e.g. Romance" required>
                                        <datalist id="rq-genres">
                                            @foreach ($genres as $g)
                                                <option value="{{ $g }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                    @error('genre') <p class="auth-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="auth-field">
                                <label for="email">Your email <span class="rq-req">*</span></label>
                                <div class="auth-input @error('email') has-error @enderror">
                                    <i class="fa-regular fa-envelope"></i>
                                    <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="you@example.com" required>
                                </div>
                                @error('email') <p class="auth-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="auth-field">
                                <label for="info">Anything else? <span class="rq-optional">Optional</span></label>
                                <textarea id="info" name="info" rows="3" class="rq-textarea"
                                    placeholder="Edition, translation, or why you'd like it">{{ old('info') }}</textarea>
                            </div>

                            <button type="submit" class="auth-submit"><i class="fa-solid fa-paper-plane"></i> Send request</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    @endsection
</body>
</html>
