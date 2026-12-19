<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | NoveLite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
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
                    <span class="breadcrumb-current">About Us</span>
                </div>

                <div class="main_section pg">
                    {{-- Intro --}}
                    <section class="ab-hero">
                        <div>
                            <span class="ab-eyebrow">About NoveLite</span>
                            <h1>Great books, free for everyone.</h1>
                            <p>NoveLite is a free online library of public-domain classics. Browse by genre, borrow and download EPUBs, keep a read list, and share reviews with other readers.</p>
                            <div class="ab-actions">
                                <a href="{{ route('advancedSearch') }}" class="pg-btn pg-btn--solid"><i class="fa-solid fa-magnifying-glass"></i> Start browsing</a>
                                @guest
                                    <a href="{{ route('signup') }}" class="pg-btn pg-btn--ghost">Create a free account</a>
                                @endguest
                            </div>
                        </div>
                        <div class="ab-covers" aria-hidden="true">
                            @foreach ($covers as $i => $cover)
                                <img src="{{ $cover->cover_file_path }}" alt="" class="ab-cover ab-cover--{{ $i + 1 }}">
                            @endforeach
                        </div>
                    </section>

                    {{-- Live numbers --}}
                    <section class="ab-stats" aria-label="NoveLite in numbers">
                        <div class="ab-stat"><strong>{{ number_format($stats['books']) }}</strong><span>books listed</span></div>
                        <div class="ab-stat"><strong>{{ $stats['genres'] }}</strong><span>genres to explore</span></div>
                        <div class="ab-stat"><strong>{{ $stats['languages'] }}</strong><span>languages</span></div>
                        <div class="ab-stat"><strong>{{ number_format($stats['downloadable']) }}</strong><span>free to borrow</span></div>
                    </section>

                    {{-- What / where from --}}
                    <section class="ab-grid">
                        <article class="ab-card">
                            <span class="ab-card__icon"><i class="fa-solid fa-bullseye"></i></span>
                            <h2>Our mission</h2>
                            <p>Make classic literature easy to find and pleasant to read, with no paywalls and no clutter.</p>
                            <ul>
                                <li>Public-domain classics, free to borrow and download</li>
                                <li>Simple genres instead of library jargon</li>
                                <li>Reviews from real readers, not algorithms</li>
                            </ul>
                        </article>
                        <article class="ab-card">
                            <span class="ab-card__icon"><i class="fa-solid fa-scroll"></i></span>
                            <h2>Where the books come from</h2>
                            <p>NoveLite started out with books from <a href="https://www.gutenberg.org" target="_blank" rel="noopener">Project Gutenberg</a> only. The library has since grown, with book details now drawn from Open Library and Google Books as well.</p>
                            <p>Free downloads come from Project Gutenberg and the Internet Archive. A few listed books are still under copyright, so you can read about them, save them and review them, but not borrow them.</p>
                            <p>Missing something? <a href="{{ route('request_book') }}">Request a book</a> and we'll look for it.</p>
                        </article>
                    </section>

                    {{-- Team --}}
                    <section class="ab-team">
                        <h2>The team</h2>
                        <p class="ab-team__sub">NoveLite started as our school project. We've kept improving it since.</p>
                        <div class="ab-team__grid">
                            @foreach ([
                                ['Jon Patric Garganian', 'Team lead', 'profile1.jpg'],
                                ['Justine Limguis', 'Developer', 'profile2.jpg'],
                                ['Drahcir Riegnier Santos', 'Developer', 'profile3.jpg'],
                            ] as [$name, $role, $photo])
                                <article class="ab-member">
                                    <img src="{{ asset('assets/' . $photo) }}" alt="Portrait of {{ $name }}" loading="lazy">
                                    <h3>{{ $name }}</h3>
                                    <p>{{ $role }}</p>
                                </article>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>
        </main>
    @endsection
</body>
</html>
