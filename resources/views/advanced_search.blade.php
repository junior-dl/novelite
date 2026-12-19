<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Search | NoveLite</title>
    <link href="{{ asset('/css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/advanced_search.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/advanced_search_responsive.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    @extends('layouts.layout')
    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <a href="{{ route('advancedSearch') }}">Advanced Search</a>
                    @if ($searchTerm)
                        <span> / </span>
                        <span>{{ !empty($subject) ? $subject : 'Results for "' . $searchTerm . '"' }}</span>
                    @endif
                </div>

                <div class="main_section">

                    <div class="search-header">
                        <h1>{{ !empty($subject) ? 'Books about “' . $subject . '”' : 'Results' }}</h1>
                        <div class="searchBar">
                            <a class="menu" href="{{ route('advancedSearch') }}" title="Advanced search" aria-label="Advanced search"><i class="fa-solid fa-sliders"></i></a>
                            <form action="{{ route('advancedSearch') }}" method="GET">
                                <input type="search" placeholder="Search books by title…" aria-label="Search books by title" name="q"
                                    value="{{ $searchTerm ?? '' }}">
                                    
                                <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>

                    <div class="main-content">
                        <aside class="sidebar" id="sidebar-filters" aria-expanded="false">
                            <div class="filter-section">
                                <h2 class="filter">Sort by</h2>
                                <div class="sort-options">
                                    <select id="sort-by">
                                        <option value="title">Title</option>
                                        <option value="author">Author Name</option>
                                        <option value="rating">Rating</option>
                                        <option value="published_date">Date Published</option>
                                        <option value="reviews_count">Number of Reviews</option>
                                    </select>
                                </div>
                            </div>

                            <div class="filter-section">
                                <h2 class="filter">Subject</h2>
                                <div class="filter-options" id="subject-filter">
                                    {{-- <div class="filter-column">
                                    <label><input type="checkbox" name="subject[]" value="1"> Art Instruction</label>
                                    <label><input type="checkbox" name="subject[]" value="2"> Art History</label>
                                    <label><input type="checkbox" name="subject[]" value="3"> Design</label>
                                    <label><input type="checkbox" name="subject[]" value="4"> Graphic Design</label>
                                    <label><input type="checkbox" name="subject[]" value="5"> Music</label>
                                    <label><input type="checkbox" name="subject[]" value="6"> Music Theory</label>
                                    <label><input type="checkbox" name="subject[]" value="7"> Painting</label>
                                    <label><input type="checkbox" name="subject[]" value="8"> Fantasy</label>
                                </div>
                                <div class="filter-column">
                                    <label><input type="checkbox" name="subject[]" value="9"> Historical Fiction</label>
                                    <label><input type="checkbox" name="subject[]" value="10"> Horror</label>
                                    <label><input type="checkbox" name="subject[]" value="11"> Humor</label>
                                    <label><input type="checkbox" name="subject[]" value="12"> Mystery</label>
                                    <label><input type="checkbox" name="subject[]" value="13"> Plays</label>
                                    <label><input type="checkbox" name="subject[]" value="14"> Poetry</label>
                                    <label><input type="checkbox" name="subject[]" value="15"> Romance</label>
                                </div>
                                <div class="filter-column">
                                    <label><input type="checkbox" name="subject[]" value="16"> Short Stories</label>
                                    <label><input type="checkbox" name="subject[]" value="17"> Thriller</label>
                                    <label><input type="checkbox" name="subject[]" value="18"> Young Adult</label>
                                    <label><input type="checkbox" name="subject[]" value="19"> Computer Science</label>
                                    <label><input type="checkbox" name="subject[]" value="20"> Psychology</label>
                                    <label><input type="checkbox" name="subject[]" value="21"> Ancient Civilization</label>
                                    <label><input type="checkbox" name="subject[]" value="22"> World History</label>
                                </div>
                                <div class="filter-column">
                                    <label><input type="checkbox" name="subject[]" value="23"> Social Life & Customs</label>
                                    <label><input type="checkbox" name="subject[]" value="24"> Autobiographies</label>
                                    <label><input type="checkbox" name="subject[]" value="25"> Composers</label>
                                    <label><input type="checkbox" name="subject[]" value="26"> Artists</label>
                                    <label><input type="checkbox" name="subject[]" value="27"> Kids Book</label>
                                    <label><input type="checkbox" name="subject[]" value="28"> Picture Books</label>
                                </div> --}}

                                    <div class="filter-column">
                                        @foreach ($subjects as $subject)
                                            <label>
                                                <input type="checkbox" name="subject[]"
                                                    value="{{ $subject->subject_cat_id }}">
                                                {{ $subject->subject_name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="filter-section">
                                <h2 class="filter">Format</h2>
                                <div class="filter-options" id="format-filter">
                                    <label><input type="checkbox" name="format[]" value="ePub"> ePub</label>
                                </div>
                            </div>

                            <div class="filter-section">
                                <h2 class="filter">Language</h2>
                                <div class="filter-options" id="language-filter">
                                    <label><input type="checkbox" name="language[]" value="English"> English</label>
                                </div>
                            </div>

                            <div class="filter-section">
                                <h2 class="filter">Rating</h2>
                                <div class="filter-options" id="rating-filter">
                                    <label><input type="checkbox" name="rating[]" value="5"> 5 &nbsp;<i
                                            class="fa-solid fa-star"></i></label>
                                    <label><input type="checkbox" name="rating[]" value="4"> 4 &nbsp;<i
                                            class="fa-solid fa-star"></i></label>
                                    <label><input type="checkbox" name="rating[]" value="3"> 3 &nbsp;<i
                                            class="fa-solid fa-star"></i></label>
                                    <label><input type="checkbox" name="rating[]" value="2"> 2 &nbsp;<i
                                            class="fa-solid fa-star"></i></label>
                                    <label><input type="checkbox" name="rating[]" value="1"> 1 &nbsp;<i
                                            class="fa-solid fa-star"></i></label>
                                </div>
                            </div>

                            <button id="sortAndFilterBtn" class="sortAndFilter-btn">Apply Filters</button>
                            <button id="clearFilter" class="clear-filter-btn">Clear all filters</button>
                        </aside>

                        <div class="books-content">
                            @if ($books->count() > 0)
                                <div class="book-collections">
                                    @foreach ($books as $book)
                                        <a href="{{ route('bookPage', ['slug' => $book->slug]) }}" class="book-link"
                                            data-author="{{ strtolower($book->author) }}"
                                            data-rating="{{ $book->reviews->avg('rating_score') ?? 0 }}"
                                            data-published="{{ $book->published_date }}" data-format="{{ $book->format }}"
                                            data-language="{{ $book->language }}"
                                            data-reviews="{{ $book->reviews->count() }}"
                                            @foreach ($book->subjectCategories as $subject)
                                       data-subject-id="{{ $subject->subject_cat_id }}" @endforeach>
                                            <div class="card-container" title="{{$book->title}}">
                                                <div class="book-details">
                                                    <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                                        alt="{{ $book->title }} cover" class="image">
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
                                {{ $books->links() }}
                            @else
                                <div class="no-results">
                                    @if ($searchTerm)
                                        <p>No books found for "{{ $searchTerm }}".</p>
                                    @else
                                        <p>Please enter a search term to find books.</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    @endsection

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const sortSelect = document.getElementById('sort-by');
            const bookCollections = document.querySelector('.book-collections');
            const bookLinks = bookCollections ? Array.from(bookCollections.querySelectorAll('.book-link')) : [];
            const filterSections = document.querySelectorAll('.filter-section h2.filter');
            const filterOptions = document.querySelectorAll('.filter-options');

            // Initially hide filter options on smaller screens
            if (window.innerWidth < 769) {
                filterOptions.forEach(options => {
                    options.style.display = 'none';
                });
            }

            // Toggle filter options on header click
            filterSections.forEach(header => {
                header.addEventListener('click', function() {
                    const options = this.nextElementSibling;
                    if (options) {
                        options.style.display = options.style.display === 'none' ? 'block' : 'none';
                        // You can add/remove a class on the header to change the icon (+) / (-) for better visual feedback
                    }
                });
            });

            // Cache book data
            const initialBooksData = bookLinks.map(link => ({
                element: link,
                title: link.querySelector('.book-details h1')?.textContent.trim().toLowerCase() || '',
                author: link.dataset.author || '',
                rating: parseFloat(link.dataset.rating) || 0,
                publishedDate: link.dataset.published ? new Date(link.dataset.published) : null,
                reviewsCount: parseInt(link.dataset.reviews) || 0,
                format: link.dataset.format?.toLowerCase() || '',
                language: link.dataset.language?.toLowerCase() || '',
                subjectIds: Array.from(link.attributes)
                    .filter(attr => attr.name.startsWith('data-subject-id'))
                    .map(attr => parseInt(attr.value))
            }));

            // Filter and sort functionality
            window.applySortAndFilter = function() {
                if (!bookCollections) return;

                // Get selected filters
                const sortBy = sortSelect.value;
                const selectedFilters = {
                    subject: getCheckedValues('subject'),
                    format: getCheckedValues('format'),
                    language: getCheckedValues('language'),
                    rating: getCheckedValues('rating').map(Number)
                };

                // Filter books
                const filteredBooks = initialBooksData.filter(book => {
                    return (
                        (selectedFilters.subject.length === 0 || selectedFilters.subject.some(id =>
                            book.subjectIds.includes(id))) &&
                        (selectedFilters.format.length === 0 || selectedFilters.format.includes(book
                            .format)) &&
                        (selectedFilters.language.length === 0 || selectedFilters.language.includes(
                            book.language)) &&
                        (selectedFilters.rating.length === 0 || selectedFilters.rating.includes(Math
                            .floor(book.rating)))
                    );
                });

                // Sort books
                const sortedBooks = [...filteredBooks].sort((a, b) => {
                    switch (sortBy) {
                        case 'title':
                            return a.title.localeCompare(b.title);
                        case 'author':
                            return a.author.localeCompare(b.author);
                        case 'rating':
                            return b.rating - a.rating;
                        case 'published_date':
                            return (a.publishedDate || new Date(0)) - (b.publishedDate || new Date(0));
                        case 'reviews_count':
                            return b.reviewsCount - a.reviewsCount;
                        default:
                            return 0;
                    }
                });

                // Render results
                bookCollections.innerHTML = '';
                sortedBooks.forEach(book => {
                    const clone = book.element.cloneNode(true);
                    bookCollections.appendChild(clone);
                });

                // Auto-hide filters on mobile after applying
                if (window.innerWidth < 769) {
                    filterOptions.forEach(options => {
                        options.style.display = 'none';
                    });
                    // Scroll to results
                    setTimeout(() => {
                        bookCollections.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 100);
                }
            };

            // Clear filters
            document.getElementById('clearFilter')?.addEventListener('click', function() {
                document.querySelectorAll('.filter-options input[type="checkbox"]').forEach(cb => {
                    cb.checked = false;
                });
                sortSelect.value = 'title';

                if (bookCollections) {
                    bookCollections.innerHTML = '';
                    initialBooksData.forEach(book => {
                        bookCollections.appendChild(book.element.cloneNode(true));
                    });
                }

                // Optionally collapse filters after clearing on mobile
                if (window.innerWidth < 769) {
                    filterOptions.forEach(options => {
                        options.style.display = 'none';
                    });
                }
            });

            // Helper function to get checked values
            function getCheckedValues(name) {
                return Array.from(document.querySelectorAll(`input[name="${name}[]"]:checked`))
                    .map(el => el.value.toLowerCase());
            }

            // Initialize
            document.getElementById('sortAndFilterBtn')?.addEventListener('click', applySortAndFilter);

            // Responsive behavior (collapse filters on larger screens)
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 769) {
                    filterOptions.forEach(options => {
                        options.style.display = 'block'; // Show filters on larger screens
                    });
                } else {
                    filterOptions.forEach(options => {
                        options.style.display = 'none'; // Hide filters on smaller screens initially
                    });
                }
            });
        });
    </script>
</body>

</html>
