<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link href="/css/trending_page.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/trending_page.css')) }}" rel="stylesheet" /> 
</head>
<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                <a><b>Popular Trending Books</b></a>
                </div>
                <div class="main_section">
                    <div class="trending_header">
                        <h1>Popular/Trending Books</h1>
                        <div class="searchBar">
                            <a class="menu" href="{{ route('advancedSearch') }}" title="Advanced search" aria-label="Advanced search"><i class="fa-solid fa-sliders"></i></a>
                            <form action="{{ route('advancedSearch') }}" method="GET">
                                <input type="search" placeholder="Search books by title…" aria-label="Search books by title" name="q"
                                    value="{{ $searchTerm ?? '' }}">
                                    
                                <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="trending_content">

                        <!--This can be looped similar to that of a collectionPage but under the Popular category -->
                        
                        @foreach($trending_books as $book)
                        <a href="{{ route('bookPage', ['slug' => $book->slug]) }}?sid={{ $book->subjectCategories->first()->subject_cat_id ?? '' }}" class="book-link">
                            <div class="card-container" title="{{ $book->title }}">
                                <div class="book-details">
                                    <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                        alt="{{ $book->title }} cover" class="image">

                                        <h1>{{ $book->main_title }}</h1>
                                            <p class="card-author">{{ $book->author }}</p>
                                    </div>
                                    
                                    <!-- <div class="action-buttons">
                                        <button class="b-btn" title="Borrow">Borrow</button>
                                    </div> -->
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>

    @endsection
</body>
</html>