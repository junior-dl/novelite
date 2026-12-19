<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- LINKING GOOGLE FONTS FOR ICONS --}}
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=chevron_right" />

    {{-- LINKING SWIPERJS CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


    <link href="/css/home.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/home.css')) }}" rel="stylesheet">
    <link href="/css/bookPage.css" rel="stylesheet">
    <link href="/css/bookPageResponsiveLayout.css" rel="stylesheet">
    <link href="/css/book_page_carousel.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/book_page_carousel.css')) }}" rel="stylesheet">
    <link href="/css/book_page_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/book_page_refresh.css')) }}" rel="stylesheet">

    <title>{{ $book->title }} | NoveLite</title>
</head>

<body>@extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                {{-- BREADCRUMBS ------------------------- --}}
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <a href="{{ route('collection') }}">Collection Subjects</a>
                    <span> / </span>
                    @if ($currentSubject)
                        <a href="{{ route('collection.show', ['slug' => $currentSubject->slug]) }}">
                            <span>{{ $currentSubject->subject_name }}</span>
                        </a>
                        <span> / </span>
                    @endif
                    <span class="breadcrumb-current" title="{{ $book->title }}">{{ $book->main_title }}</span>
                </div>

                {{-- MAIN SECTION ------------------------- --}}
                <div class="main_section">
                    <div class="main_book_details">
                        {{-- BOOK COVER ------------------- --}}
                        <div class="book_cover_image">
                            <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                alt="{{ $book->title }} cover" class="image">
                        </div>

                        {{-- BOOK DETAILS ------------------ --}}
                        <div class="book_details">
                            <h1 class="book-title">{{ $book->main_title }}</h1>
                            @if ($book->subtitle)
                                <p class="book-subtitle">{{ $book->subtitle }}</p>
                            @endif
                            <div class="author">by <span class="authorName">{{ $book->author }}</span></div>

                            @if ($relatedSubjects->count() > 0)
                                <div class="genre-chips">
                                    @foreach ($relatedSubjects as $chip)
                                        <a class="genre-chip" href="{{ route('collection.show', ['slug' => $chip->slug]) }}">{{ $chip->subject_name }}</a>
                                    @endforeach
                                </div>
                            @endif

                            {{-- PRODUCT DETAILS ---------- --}}
                            <div class="product-details">
                                <h2>Details</h2>
                                <table>

                                    @if ($book->publisher)
                                        <tr>
                                            <th>Publisher</th>
                                            <td>{{ $book->publisher }}</td>
                                        </tr>
                                    @endif
                                    @if ($book->first_published_year)
                                        <tr>
                                            <th>First published</th>
                                            <td>{{ $book->first_published_year }}</td>
                                        </tr>
                                    @endif
                                    @if ($book->published_date)
                                        <tr>
                                            <th>Published Date</th>
                                            <td>{{ $book->published_date ? $book->published_date->format('m/d/Y') : 'Not Available' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if (true)
                                        <tr>
                                            <th>Format</th>
                                            <td>{{ $book->format ?: 'No free file' }}</td>
                                        </tr>
                                    @endif
                                    @if ($book->language)
                                        <tr>
                                            <th>Language</th>
                                            <td>{{ $book->language_name }}</td>
                                        </tr>
                                    @endif
                                    @if ($book->isbn)
                                        <tr>
                                            <th>ISBN</th>
                                            <td>{{ $book->isbn }}</td>
                                        </tr>
                                    @endif
                                    @if ($book->number_of_pages)
                                        <tr>
                                            <th>Number of Pages</th>
                                            <td>{{ $book->number_of_pages }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>

                            {{-- ACTION BUTTONS FOR BORROW AND WISHLIST --}}
                            {{-- ACTION BUTTONS FOR BORROW AND WISHLIST --}}
                            @if ($errors->has('borrow'))
                                <p class="borrow-note borrow-note--error"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first('borrow') }}</p>
                            @elseif (session('success') && !old('review'))
                                <p class="borrow-note"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</p>
                            @endif
                            <div class="actions">
                                @if (!$book->is_available)
                                    <span class="btn unavailable-btn" title="Still under copyright, so there's no free file">
                                        <i class="fa-solid fa-lock"></i> Not available to borrow
                                    </span>
                                @elseif (Auth::check() && $userHasBorrowed)
                                    <a href="{{ $book->book_file_path }}" class="btn download-btn" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-download"></i> Download {{ $book->format }}
                                    </a>
                                @else
                                    <form action="{{ route('book.borrow', ['id' => $book->book_id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn borrow-btn">Borrow</button>
                                    </form>
                                @endif






                                @if ($alreadyInWishlist)
                                    <!-- Form to remove from wishlist -->
                                    <form action="{{ route('book.removeFromWishlist', $book->book_id) }}" method="POST">
                                        @csrf
                                        @method('DELETE') <!-- Using DELETE method -->
                                        <button type="submit" class="btn btn-danger added_to_wishlist"><i
                                                class="fa-solid fa-heart"></i> Added to read list</button>
                                    </form>
                                @else
                                    <!-- Form to add to wishlist -->
                                    <form action="{{ route('book.addToWishlist', $book->book_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary add_to_wishlist"><i
                                                class="fa-regular fa-heart"></i> Add to read list</button>
                                    </form>
                                @endif

                                {{-- <a href="#" class="btn wishlist-btn"><i class="fa-regular fa-heart"></i> Add to
                                    Wishlist</a> --}}
                            </div>
                        </div>
                    </div>

                    {{-- DESCRIPTION ----------------------------- --}}
                    <div class="description-row">
                        <div class="description">
                            <h2>Description</h2>
                            @if (trim($book->description) !== '')
                                <p>{{ $book->description }}</p>
                            @else
                                @php $subjectHints = collect($book->subjects ?? [])->take(3)->map(fn ($s) => Str::lower($s)); @endphp
                                <div class="desc-empty">
                                    <i class="fa-solid fa-feather-pointed"></i>
                                    <div>
                                        <p class="desc-empty__title">We don't have a summary for this one yet.</p>
                                        <p class="desc-empty__text">
                                            <em>{{ $book->main_title }}</em> by {{ $book->author }}@if ($book->first_published_year), first published in {{ $book->first_published_year }}@endif.
                                            @if ($subjectHints->isNotEmpty())
                                                Readers file it under {{ $subjectHints->join(', ', ' and ') }}.
                                            @endif
                                        </p>
                                        @auth
                                            <a href="#reviews" class="desc-empty__link">Read it already? Tell others what it's about <i class="fa-solid fa-arrow-down"></i></a>
                                        @endauth
                                    </div>
                                </div>
                            @endif
                        </div>

                        <aside class="book-facts">
                            <h3>About this book</h3>
                            <dl>
                                <div><dt>Borrowed on NoveLite</dt><dd>{{ $book->times_borrowed }} {{ Str::plural('time', $book->times_borrowed) }}</dd></div>
                            </dl>
                            @php $subjects = is_array($book->subjects) ? $book->subjects : []; @endphp
                            @if (count($subjects))
                                <h4>Subjects</h4>
                                <ul>
                                    @foreach (array_slice($subjects, 0, 6) as $subject)
                                        <li><a href="{{ route('advancedSearch', ['subject' => $subject]) }}">{{ Str::ucfirst($subject) }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </aside>
                    </div>

                    {{-- BOOK RECOMMENDATIONS -------------------- --}}
                    @if ($recommendations->count() > 0)
                        <div class="recommendations">
                            <h2>You may also like</h2>

                            {{-- CAROUSEL: SWIPER --}}
                            <div class="swiper">
                                <div class="card-wrapper swiper-wrapper">
                                    @foreach ($recommendations as $recommendedBook)
                                        <div class="swiper-slide">
                                            <a href="{{ route('bookPage', ['slug' => $recommendedBook->slug, 'sid' => $recommendedBook->subjectCategories->contains($currentSubject) ? $currentSubject->subject_cat_id ?? null : $recommendedBook->subjectCategories->first()->subject_cat_id ?? null]) }}"
                                                class="card-link">

                                                <img src="{{ Str::startsWith($recommendedBook->cover_file_path, ['http://', 'https://']) ? $recommendedBook->cover_file_path : asset('storage/books/' . $recommendedBook->cover_file_path) }}"
                                                    alt="{{ $recommendedBook->title }} cover" class="card-image">
                                                <div class="c-description">
                                                    <h2 class="c-title">{{ $recommendedBook->main_title }}</h2>
                                                    <p class="c-author">{{ $recommendedBook->author }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                    @endif

                    <div class="reviews-row" id="reviews">
                    {{-- RATINGS AND REVIEW --------------------- --}}
                    <div class="review-form mt-5">
                        <h2>Leave a Review</h2>

                        @auth
                            @if (session('success'))
                                <div class="review-flash" role="status">
                                    <i class="fa-solid fa-circle-check"></i> Thanks! Your review is posted below.
                                </div>
                            @endif

                            <form class="review-card" method="POST" action="{{ route('books.reviews.submit', ['book' => $book->book_id]) }}">
                                @csrf
                                <div class="review-card__head">
                                    @php $me = Auth::user(); @endphp
                                    @if ($me->avatar_url)
                                        <img class="review-card__avatar" src="{{ $me->avatar_url }}" alt="">
                                    @else
                                        <span class="review-card__avatar review-card__avatar--initial">{{ $me->initial }}</span>
                                    @endif
                                    <div>
                                        <p class="review-card__name">{{ $me->username }}</p>
                                        <p class="review-card__hint">Reviewing <em>{{ $book->main_title }}</em></p>
                                    </div>
                                </div>

                                <fieldset class="rate">
                                    <legend>Your rating</legend>
                                    <div class="rate__stars">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <input type="radio" id="rate-{{ $i }}" name="rating" value="{{ $i }}" @checked(old('rating') == $i) required>
                                            <label for="rate-{{ $i }}" title="{{ $i }} {{ Str::plural('star', $i) }}"><i class="fa-solid fa-star"></i></label>
                                        @endfor
                                    </div>
                                    <span class="rate__label" data-default="Tap a star">Tap a star</span>
                                </fieldset>
                                @error('rating') <p class="review-error">Please pick a star rating.</p> @enderror

                                <label class="review-card__label" for="review">Your review</label>
                                <textarea id="review" name="review" rows="5" maxlength="2000" required
                                    placeholder="What did you like or dislike? Would you recommend it?">{{ old('review') }}</textarea>
                                @error('review') <p class="review-error">{{ $message }}</p> @enderror

                                <div class="review-card__foot">
                                    <span class="review-card__count"><span id="review-count">0</span> / 2000</span>
                                    <button type="submit" class="review-submit"><i class="fa-solid fa-paper-plane"></i> Post review</button>
                                </div>
                            </form>
                        @else
                            <div class="empty-card">
                                <div class="empty-icon"><i class="fa-regular fa-pen-to-square"></i></div>
                                <div class="empty-text">
                                    <h3>Read this one?</h3>
                                    <p>Log in to rate it and share what you thought with other readers.</p>
                                </div>
                                <div class="empty-actions">
                                    <a href="{{ route('login') }}" class="pill pill-solid">Log in</a>
                                    <a href="{{ route('signup') }}" class="pill pill-outline">Create an account</a>
                                </div>
                            </div>
                        @endauth
                    </div>





                    {{-- CUSTOMER REVIEWS ----------------------- --}}
                    <div class="reviews">
                        <h2>Reader Reviews</h2>
                        @if ($reviews && $reviews->count() > 0)
                            @php $avg = round($reviews->avg('rating_score'), 1); @endphp
                            <div class="reviews-summary">
                                <span class="reviews-summary__score">{{ number_format($avg, 1) }}</span>
                                <span class="reviews-summary__stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= round($avg) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                    @endfor
                                </span>
                                <span class="reviews-summary__count">{{ $reviews->count() }} {{ Str::plural('review', $reviews->count()) }}</span>
                            </div>
                        @endif

                        @if ($reviews && $reviews->count() > 0)
                            @foreach ($book->reviews->sortByDesc('created_at') as $review)
                                <div class="review-item">
                                    <div class="review-header">
                                        {{-- IMAGE, NAME, STAR REVIEW` --}}
                                        <div class="review-details">

                                            {{-- AVATAR IMAGE --}}
                                            <div class="avatar-image">
                                                @php
                                                    $profilePicture = $review->user->profile_picture_path;
                                                    $isUrl = filter_var($profilePicture, FILTER_VALIDATE_URL);
                                                @endphp

                                                <img src="{{ $isUrl ? $profilePicture : asset($profilePicture) }}"
                                                    alt="Profile Picture" class="profile_image" id="profileImage">
                                            </div>

                                            {{-- USERNAME AND STAR REVIEW --}}
                                            <div class="details">
                                                <h3 class="reviewer-name">{{ $review->user->username ?? 'Anonymous' }}
                                                </h3>

                                                <div class="star-rating">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating_score)
                                                            <i class="fa-solid fa-star"></i>
                                                        @else
                                                            <i class="fa-regular fa-star"></i>
                                                        @endif
                                                    @endfor
                                                    <span>{{ $review->rating_score }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- REVIEW DATE --}}
                                        <div class="review-date">
                                            @if ($review->created_at)
                                                <span title="{{ \Carbon\Carbon::parse($review->created_at)->format('j F Y, g:i a') }}">{{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}</span>
                                            @else
                                                <p>No date available</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="review-text">
                                        <p>{{ $review->review_text }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-card empty-card--quiet">
                                <div class="empty-icon"><i class="fa-regular fa-comments"></i></div>
                                <div class="empty-text">
                                    <h3>No reviews yet</h3>
                                    <p>
                                        @auth
                                            Be the first to tell others what you thought of <em>{{ $book->main_title }}</em>.
                                        @else
                                            Nobody has reviewed <em>{{ $book->main_title }}</em> yet. Borrow it and be the first.
                                        @endauth
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                    </div>{{-- /reviews-row --}}
                </div>
            </div>
        </main>
    @endsection

    {{-- linking SwiperJS Script --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Script to initialize swiperJS --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const swiper = new Swiper('.recommendations .swiper', {
                slidesPerView: 2,
                slidesPerGroup: 2,
                spaceBetween: 16,
                navigation: {
                    nextEl: '.recommendations .swiper-button-next',
                    prevEl: '.recommendations .swiper-button-prev',
                },
                pagination: {
                    el: '.recommendations .swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    1100: { slidesPerView: 5, slidesPerGroup: 5, spaceBetween: 20 },
                    860:  { slidesPerView: 4, slidesPerGroup: 4, spaceBetween: 18 },
                    560:  { slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 16 },
                },
            });

            console.log(swiper); // Check if Swiper initializes
        });
    </script>

    {{-- SCRIPT TO BORROW BOOK --}}
    <script>
        function borrowBook() {
            // Submit the form to log the borrow action in the database
            document.getElementById('borrowForm').submit();

            // Hide the borrow button and show the download button
            document.getElementById('borrowButton').style.display = 'none';
            document.getElementById('downloadButton').style.display = 'inline-block';
        }
    </script>
    {{-- REVIEW FORM: rating words + character count --}}
    <script>
        (function () {
            const words = ['', 'Didn’t like it', 'It was okay', 'Liked it', 'Really liked it', 'Loved it'];
            const label = document.querySelector('.rate__label');
            const inputs = document.querySelectorAll('.rate input');
            const labels = document.querySelectorAll('.rate__stars label');
            if (label) {
                const current = () => {
                    const c = document.querySelector('.rate input:checked');
                    return c ? words[c.value] : label.dataset.default;
                };
                inputs.forEach((i) => i.addEventListener('change', () => (label.textContent = current())));
                labels.forEach((l) => {
                    const v = document.getElementById(l.htmlFor).value;
                    l.addEventListener('mouseenter', () => (label.textContent = words[v]));
                    l.addEventListener('mouseleave', () => (label.textContent = current()));
                });
                label.textContent = current();
            }
            const ta = document.getElementById('review');
            const count = document.getElementById('review-count');
            if (ta && count) {
                const upd = () => (count.textContent = ta.value.length);
                ta.addEventListener('input', upd);
                upd();
            }
        })();
    </script>

</body>

</html>
