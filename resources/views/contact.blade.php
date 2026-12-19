<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | NoveLite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="/css/auth_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/auth_refresh.css')) }}" rel="stylesheet">
    <link href="/css/pages_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/pages_refresh.css')) }}" rel="stylesheet">
</head>
<body>
    @extends('layouts.layout')
    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <span class="breadcrumb-current">Contact Us</span>
                </div>

                <div class="main_section pg">
                    <div class="pg-head">
                        <h1>Get in touch</h1>
                        <p>Questions, feedback or a bug to report? Pick the quickest route below.</p>
                    </div>

                    {{-- Quick routes (all real, on-site) --}}
                    <div class="pg-routes">
                        <a href="{{ route('faq') }}" class="pg-route">
                            <span class="pg-route__icon"><i class="fa-solid fa-circle-question"></i></span>
                            <span>
                                <strong>Check the FAQs</strong>
                                <small>Accounts, borrowing, downloads and more</small>
                            </span>
                            <i class="fa-solid fa-arrow-right pg-route__arrow"></i>
                        </a>
                        <a href="{{ route('request_book') }}" class="pg-route">
                            <span class="pg-route__icon"><i class="fa-solid fa-book-medical"></i></span>
                            <span>
                                <strong>Request a book</strong>
                                <small>Ask us to add a title to the library</small>
                            </span>
                            <i class="fa-solid fa-arrow-right pg-route__arrow"></i>
                        </a>
                        <a href="#message" class="pg-route">
                            <span class="pg-route__icon"><i class="fa-solid fa-paper-plane"></i></span>
                            <span>
                                <strong>Send a message</strong>
                                <small>Anything else, we read every one</small>
                            </span>
                            <i class="fa-solid fa-arrow-down pg-route__arrow"></i>
                        </a>
                    </div>

                    {{-- Message form --}}
                    <section class="pg-form" id="message">
                        <div class="pg-form__intro">
                            <h2>Send us a message</h2>
                            <p>We'll reply to the email you give us. Usually within a few days.</p>
                        </div>

                        <div class="auth-form pg-form__body">
                            @if (session('success'))
                                <div class="rq-success" role="status">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('contact.send') }}#message" novalidate>
                                @csrf
                                <div class="auth-row">
                                    <div class="auth-field">
                                        <label for="name">Your name</label>
                                        <div class="auth-input @error('name') has-error @enderror">
                                            <i class="fa-regular fa-user"></i>
                                            <input id="name" type="text" name="name" value="{{ old('name', Auth::user()->username ?? '') }}" placeholder="Your name" required>
                                        </div>
                                        @error('name') <p class="auth-error">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="auth-field">
                                        <label for="email">Email</label>
                                        <div class="auth-input @error('email') has-error @enderror">
                                            <i class="fa-regular fa-envelope"></i>
                                            <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="you@example.com" required>
                                        </div>
                                        @error('email') <p class="auth-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="auth-field">
                                    <label for="subject">Subject</label>
                                    <div class="auth-input @error('subject') has-error @enderror">
                                        <i class="fa-solid fa-tag"></i>
                                        <input id="subject" type="text" name="subject" value="{{ old('subject') }}" list="pg-subjects" placeholder="What's it about?" required>
                                        <datalist id="pg-subjects">
                                            <option value="Feedback">
                                            <option value="Problem with my account">
                                            <option value="A book won't download">
                                            <option value="Report a bug">
                                        </datalist>
                                    </div>
                                    @error('subject') <p class="auth-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="message">Message</label>
                                    <textarea id="message" name="message" rows="5" class="rq-textarea" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                                    @error('message') <p class="auth-error">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" class="auth-submit"><i class="fa-solid fa-paper-plane"></i> Send message</button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    @endsection
</body>
</html>
