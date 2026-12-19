<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/collectionPage.css">
    <link href="/css/main.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/main.css')) }}" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <a href="{{ route('collection') }}">Collection Subjects</a>
                    <span> / </span>
                        <b>{{ $subject->subject_name }}</b>
                </div>
                <div class="main_section">
                    <div class="collectionPage-header">
                        <h1 class="results">{{ $subject->subject_name }}</h1>
                        <div class="searchBar">
                            <a class="menu" href="{{ route('advancedSearch') }}" title="Advanced search" aria-label="Advanced search"><i class="fa-solid fa-sliders"></i></a>
                            <form action="{{ route('advancedSearch') }}" method="GET">
                                <input type="search" placeholder="Search books by title…" aria-label="Search books by title" name="q"
                                    value="{{ $searchTerm ?? '' }}">
                                    
                                <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>

                    @if ($books->count() > 0)
                        <div class="book-collections">

                            @foreach ($books as $book)
                                <a href="{{ route('bookPage', ['slug' => $book->slug]) }}?sid={{ $subject->subject_cat_id }}"
                                    class="book-link">
                                    <div class="card-container" title="{{ $book->title }}">
                                        <div class="book-details">
                                            <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                                alt="{{ $book->title }} cover" class="image" loading="lazy">

                                            <h1>{{ $book->main_title }}</h1>
                                            <p class="card-author">{{ $book->author }}</p>
                                        </div>

                                        {{-- <div class="action-buttons">
                                            <button class="b-btn" title="Borrow">Borrow</button>
                                        </div> --}}
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if ($books->hasPages())
                            <nav class="nl-pager" aria-label="Pages">
                                @if ($books->onFirstPage())
                                    <span class="nl-pager__btn is-disabled"><i class="fa-solid fa-arrow-left"></i> Previous</span>
                                @else
                                    <a class="nl-pager__btn" href="{{ $books->previousPageUrl() }}"><i class="fa-solid fa-arrow-left"></i> Previous</a>
                                @endif
                                <span class="nl-pager__info">Page {{ $books->currentPage() }} of {{ $books->lastPage() }}</span>
                                @if ($books->hasMorePages())
                                    <a class="nl-pager__btn" href="{{ $books->nextPageUrl() }}">Next <i class="fa-solid fa-arrow-right"></i></a>
                                @else
                                    <span class="nl-pager__btn is-disabled">Next <i class="fa-solid fa-arrow-right"></i></span>
                                @endif
                            </nav>
                        @endif
                    @else
                        <p>No books found for this category.</p>
                    @endif
                </div>
            </div>
        </main>
    @endsection
</body>

</html>
