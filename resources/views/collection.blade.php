<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link href="/css/home.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/home.css')) }}" rel="stylesheet">
    <link href="/css/collection_subjects.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/collection_subjects.css')) }}" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <span class="breadcrumb-current">Collection Subjects</span>
                </div>
                <div class="main_section">
                    <div class="collection_header">
                        <h1>Collection Subjects </h1>
                        <div class="searchBar">
                            <a class="menu" href="{{ route('advancedSearch') }}" title="Advanced search" aria-label="Advanced search"><i class="fa-solid fa-sliders"></i></a>
                            <form action="{{ route('advancedSearch') }}" method="GET">
                                <input type="search" placeholder="Search books by title…" aria-label="Search books by title" name="q"
                                    value="{{ $searchTerm ?? '' }}">
                                    
                                <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>
                    <p class="collection-intro">{{ number_format($totalBooks) }} free public-domain books, sorted into subjects. Pick one to start browsing.</p>

                    <section class="subject-groups">
                        @foreach ($groups as $groupName => $subjects)
                            @php $groupTotal = $subjects->sum('books_count'); @endphp
                            <div class="subject-group">
                                <div class="subject-group__head">
                                    <span class="subject-group__icon"><i class="fa-solid {{ $subjects->first()->group_icon }}"></i></span>
                                    <h2>{{ $groupName }}</h2>
                                    <span class="subject-group__count">{{ $groupTotal }} {{ Str::plural('book', $groupTotal) }}</span>
                                </div>
                                <ul class="subject-list">
                                    @foreach ($subjects as $subject)
                                        <li>
                                            @if ($subject->books_count > 0)
                                                <a href="{{ route('collection.show', ['slug' => $subject->slug]) }}" class="subject-link">
                                                    <span>{{ $subject->subject_name }}</span>
                                                    <span class="subject-count">{{ $subject->books_count }}</span>
                                                </a>
                                            @else
                                                <span class="subject-link is-empty" title="No books in this subject yet">
                                                    <span>{{ $subject->subject_name }}</span>
                                                    <span class="subject-count">0</span>
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </section>
                </div>
            </div>
        </main>
    @endsection
</body>

</html>
