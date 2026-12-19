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


    <link href="/css/home.css" rel="stylesheet">
    <link href="/css/bookPage.css" rel="stylesheet">
    <link href="/css/bookPageResponsiveLayout.css" rel="stylesheet">
    <link href="/css/book_page_carousel.css" rel="stylesheet">
    <link href="/css/book_page_refresh.css" rel="stylesheet">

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
                                    @if ($book->published_date)
                                        <tr>
                                            <th>Published Date</th>
                                            <td>{{ $book->published_date ? $book->published_date->format('m/d/Y') : 'Not Available' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($book->format)
                                        <tr>
                                            <th>Format</th>
                                            <td>{{ $book->format }}</td>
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
                            <div class="actions">
                                @if (Auth::check() && $userHasBorrowed)
                                    <!--user has to be logged in and has borrowed a book in order to see download -->
                                    <!-- Show the download button instead of borrow button -->
                                    <a href="{{ $book->book_file_path }}"
                                        class="btn download-btn" download>
                                        <i class="fa-solid fa-download"></i> Download
                                    </a>
                                @else
                                    <!-- Show the borrow button -->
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
                            <p>{{ $book->description ?: 'No description available yet.' }}</p>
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
                                        <li><a href="{{ route('advancedSearch', ['subject' => $subject]) }}">{{ $subject }}</a></li>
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

                    {{-- RATINGS AND REVIEW --------------------- --}}
                    <div class="review-form mt-5">
                        <h2>Leave a Review</h2>

                        @auth
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <div class="review-container">

                                <form method="POST" action="{{ route('books.reviews.submit', ['book' => $book->book_id]) }}">
                                    @csrf
                                    <!-- Rating system with stars -->
                                    {{-- <label for="rating">Rating</label> --}}
                                    <div id="star-rating" class="star-rating">
                                        <!-- Empty stars will be filled on click -->
                                        <span class="star" data-value="1">&#9734;</span>
                                        <span class="star" data-value="2">&#9734;</span>
                                        <span class="star" data-value="3">&#9734;</span>
                                        <span class="star" data-value="4">&#9734;</span>
                                        <span class="star" data-value="5">&#9734;</span>
                                    </div>

                                    <!-- Hidden input to store the selected rating -->
                                    <input type="hidden" id="rating" name="rating" value="" required>

                                    {{-- <label for="review">Review</label> --}}
                                    <textarea id="review" name="review" required></textarea>

                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                </form>
                            </div>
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
                                                {{ \Carbon\Carbon::parse($review->created_at)->format('d F Y h:m a') }}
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
                </div>
            </div>
        </main>
    @endsection

    {{-- linking SwiperJS Script --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Script to initialize swiperJS --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const swiper = new Swiper('.swiper', {
                slidesPerView: 4, // Shows 4 books at a time on larger screens
                slidesPerGroup: 4, // Moves 4 books per navigation click on larger screens
                spaceBetween: 0, // Reduce space between slides on larger screens
                initialSlide: 0,
                loop: false, // Set to true if you want the slider to loop

                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                // Responsive breakpoints
                breakpoints: {
                    // when window width is < 320px
                    0: { // Key of 0 will apply to the smallest screens
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        spaceBetween: 5 // Example: tighter spacing on very small screens
                    },
                    // when window width is <= 320px
                    320: {
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        spaceBetween: 10
                    },
                    // when window width is <= 414px (adjust as needed for typical small phones)
                    414: {
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        spaceBetween: 10
                    },
                    // when window width is <= 640px (typical smaller tablets/larger phones)
                    640: {
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        spaceBetween: 10
                    },
                    // when window width is <= 768px (typical tablets)
                    768: {
                        slidesPerView: 2,
                        slidesPerGroup: 2,
                        spaceBetween: 15
                    },
                    // when window width is <= 1024px (smaller desktops/larger tablets)
                    1024: {
                        slidesPerView: 3,
                        slidesPerGroup: 3,
                        spaceBetween: 25
                    },
                    // when window width is <= 1300px (larger desktops)
                    1300: {
                        slidesPerView: 4,
                        slidesPerGroup: 4,
                        spaceBetween: 30
                    },
                    // No need for a default as the initial settings cover larger screens
                }
            });

            console.log(swiper); // Check if Swiper initializes
        });
    </script>

    {{-- Script to submit review --}}
    {{-- TODO: still needs to be linked to the database --}}
    <script>
        const submitButton = document.getElementById('submit-review');
        const reviewText = document.getElementById('review-text');
        const starRatingInputs = document.querySelectorAll('input[name="rating"]');

        submitButton.addEventListener('click', () => {
            let rating = 0;
            starRatingInputs.forEach(input => {
                if (input.checked) {
                    rating = parseInt(input.value);
                }
            });

            const reviewContent = reviewText.value.trim();

            if (rating === 0) {
                alert('Please select a star rating.');
                return;
            }

            if (reviewContent === '') {
                alert('Please write a review.');
                return;
            }

            // Here, you would typically send the data to a server
            console.log('Rating:', rating);
            console.log('Review:', reviewContent);
            alert('Thank you for your review!'); // Simple feedback

            // Clear the form after submission (optional)
            starRatingInputs.forEach(input => {
                input.checked = false;
            });
            reviewText.value = '';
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

    {{-- SCRIPT FOR REVIEWS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('#star-rating .star');
            const ratingInput = document.getElementById('rating');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    ratingInput.value = value; // Update the hidden input with the selected rating

                    // Update the star display (add filled stars)
                    stars.forEach(star => {
                        star.innerHTML = '&#9734;'; // Empty star by default
                        if (star.getAttribute('data-value') <= value) {
                            star.innerHTML = '&#9733;'; // Filled star
                        }
                    });
                });

                // Optional: hover effect to show the rating preview
                star.addEventListener('mouseover', function() {
                    const value = this.getAttribute('data-value');
                    stars.forEach(star => {
                        star.innerHTML = '&#9734;';
                        if (star.getAttribute('data-value') <= value) {
                            star.innerHTML = '&#9733;';
                        }
                    });
                });

                // Reset the stars when mouse leaves
                star.addEventListener('mouseout', function() {
                    const value = ratingInput.value;
                    stars.forEach(star => {
                        star.innerHTML = '&#9734;';
                        if (star.getAttribute('data-value') <= value) {
                            star.innerHTML = '&#9733;';
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
