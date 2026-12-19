<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link href="/css/main.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/main.css')) }}" rel="stylesheet">
    <link href="/css/home.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/home.css')) }}" rel="stylesheet">
    <link href="/css/fonts.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/fonts.css')) }}" rel="stylesheet">

    <!-- Swiper CSS (For Carousel) -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />
    <link href="/css/home_carousel.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/home_carousel.css')) }}" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">

                <div class="breadcrumbs"></div>

                <div class="main_section">
                    <section class="section1">
                        <div class="s1-1">
                            <video controls preload="metadata" playsinline poster="{{ asset('assets/video-poster.jpg') }}">
                                <source src="{{asset('assets/NoveLiteVideo.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                        <div class="s1-2">
                            <div class="searchBar">
                                <a class="menu" href="{{ route('advancedSearch') }}" title="Advanced search" aria-label="Advanced search"><i class="fa-solid fa-sliders"></i></a>
                                <form action="{{ route('advancedSearch') }}" method="GET">
                                    <input type="search" placeholder="Search books by title…" aria-label="Search books by title" name="q"
                                        value="{{ $searchTerm ?? '' }}">
                                        
                                    <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>
                            </div>
                            <div class="genres-section">
                                <!-- <img src="https://placehold.co/400" alt=""> -->
                                <h2>Quick Genre Explorer</h2>
                                <div class="genres-grid">

                                    <a href="{{ route('collection.show', ['slug' => 'music']) }}"> 
                                        <div class="genre-card">
                                            <div class="emoji">🎵</div>
                                            <h3>Music</h3>
                                            <p>Explore sounds, rhythms, music theory </p>
                                        </div>
                                    </a>

                                    <a href="{{ route('collection.show', ['slug' => 'art-history']) }}">
                                        <div class="genre-card">
                                            <div class="emoji">🖼️</div>
                                            <h3>Art History</h3>
                                            <p>Discover art classics and masterpieces</p>
                                        </div>
                                    </a>

                                    <a href="{{ route('collection.show', ['slug' => 'painting']) }}">
                                        <div class="genre-card">
                                            <div class="emoji">🎨</div>
                                            <h3>Painting</h3>
                                            <p>Learn techniques and famous painters</p>
                                        </div>
                                    </a>

                                    <a href="{{ route('collection.show', ['slug' => 'fantasy']) }}">
                                        <div class="genre-card">
                                            <div class="emoji">🐉</div>
                                            <h3>Fantasy</h3>
                                            <p>Magic realms & mythical beasts</p>
                                        </div>
                                    </a>

                                    <a href="{{ route('collection.show', ['slug' => 'short-stories']) }}">
                                        <div class="genre-card">
                                            <div class="emoji">📖</div>
                                            <h3>Short Stories</h3>
                                            <p>Quick and compelling read </p>
                                        </div>
                                    </a>

                                    <a href="{{ route('collection.show', ['slug' => 'poetry']) }}">
                                        <div class="genre-card">
                                            <div class="emoji">📝</div>
                                            <h3>Poetry</h3>
                                            <p>Verses, stanzas, powerful expressions</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>
                    <div class="category_page">
                        <div class="carousel-head"><h1>Trending</h1><a href="{{ route('trending_books') }}" class="see-all">See all <i class="fa-solid fa-arrow-right"></i></a></div>
                        <div class="swiper swiper-trending">
                            <div class="swiper-wrapper">
                                @foreach($trending_books as $book)
                                <div class="swiper-slide">
                                    <a href="{{ route('bookPage', ['slug' => $book->slug]) }}?sid={{ $book->subjectCategories->first()->subject_cat_id ?? '' }}">
                                        <div class="card-container" title ="{{ $book->title }}">
                                            <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                            alt="{{ $book->title }} cover">
                                            <h3>{{ $book->main_title }}</h3>
                                            <p class="card-author">{{ $book->author }}</p>
                                        </div>
                                    </a>
                                </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>

                    <div class="category_page">
                        <div class="carousel-head"><h1>Arts</h1><a href="{{ route('collection') }}" class="see-all">See all <i class="fa-solid fa-arrow-right"></i></a></div>
                        <div class="swiper swiper-arts">
                            <div class="swiper-wrapper">
                                @foreach($arts_books as $book)
                                    <div class="swiper-slide">
                                        <a href="{{ route('bookPage', ['slug' => $book->slug]) }}?sid={{ $book->subjectCategories->first()->subject_cat_id ?? '' }}">
                                            <div class="card-container" title ="{{ $book->title }}">
                                                <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                                alt="{{ $book->title }} cover">
                                                <h3>{{ $book->main_title }}</h3>
                                                <p class="card-author">{{ $book->author }}</p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>

                    <div class="category_page">
                        <div class="carousel-head"><h1>Fiction</h1><a href="{{ route('collection') }}" class="see-all">See all <i class="fa-solid fa-arrow-right"></i></a></div>
                        <div class="swiper swiper-fiction">
                            <div class="swiper-wrapper">
                                @foreach($fiction_books as $book)
                                    <div class="swiper-slide">
                                        <a href="{{ route('bookPage', ['slug' => $book->slug]) }}?sid={{ $book->subjectCategories->first()->subject_cat_id ?? '' }}">
                                            <div class="card-container" title ="{{ $book->title }}">
                                                <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                                alt="{{ $book->title }} cover">
                                                <h3>{{ $book->main_title }}</h3>
                                                <p class="card-author">{{ $book->author }}</p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    @endsection
    
    <!--JavaScript for the swiper -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const swipers = [
            '.swiper-trending',
            '.swiper-arts',
            '.swiper-fiction',
        ];

        swipers.forEach(selector => {
            const swiperEl = document.querySelector(selector);
            if(!swiperEl) return;

            new Swiper(swiperEl, {

                slidesPerView: 2,
                slidesPerGroup: 2,
                spaceBetween: 16,
                initialSlide: 0,
        
                navigation: {
                    nextEl: swiperEl.querySelector('.swiper-button-next'),
                    prevEl: swiperEl.querySelector('.swiper-button-prev'),
                },
                pagination: {
                    el: `${selector} .swiper-pagination`,
                    clickable: true,
                },
                breakpoints: {
                    1100: { slidesPerView: 5, slidesPerGroup: 5, spaceBetween: 20 },
                    860:  { slidesPerView: 4, slidesPerGroup: 4, spaceBetween: 18 },
                    560:  { slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 16 },
                }
            });
        });

    });
    </script>

</body>
</html>
