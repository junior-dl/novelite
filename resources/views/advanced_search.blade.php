<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Search | NoveLite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="/css/advanced_search_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/advanced_search_refresh.css')) }}" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')
    @section('content')
        @php
            $hasFilters = $searchTerm !== '' || $subject || count($genreIds) || $language;
            $without = function (string $key, $value = null) {
                $params = request()->except('page');
                if ($value === null) {
                    unset($params[$key]);
                } else {
                    $params[$key] = array_values(array_diff((array) ($params[$key] ?? []), [(string) $value]));
                    if (!$params[$key]) unset($params[$key]);
                }
                return route('advancedSearch', $params);
            };
            $languageNames = ['en' => 'English', 'fr' => 'French', 'de' => 'German', 'es' => 'Spanish', 'it' => 'Italian',
                'pt' => 'Portuguese', 'nl' => 'Dutch', 'fi' => 'Finnish', 'sv' => 'Swedish', 'la' => 'Latin',
                'zh' => 'Chinese', 'ja' => 'Japanese', 'ru' => 'Russian', 'el' => 'Greek', 'tl' => 'Tagalog', 'eo' => 'Esperanto', 'pl' => 'Polish', 'da' => 'Danish', 'hu' => 'Hungarian', 'cy' => 'Welsh'];
        @endphp

        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <span class="breadcrumb-current">Advanced Search</span>
                </div>

                <div class="main_section as-page">
                    <form method="GET" action="{{ route('advancedSearch') }}" id="as-form">
                        @if ($subject)
                            <input type="hidden" name="subject" value="{{ $subject }}">
                        @endif

                        {{-- Top: title + big search --}}
                        <div class="as-top">
                            <div>
                                <h1>{{ $subject ? 'Books about “' . $subject . '”' : 'Find your next book' }}</h1>
                                <p class="as-sub">Search by title or author, then narrow it down with genres and language.</p>
                            </div>
                            <div class="searchBar as-search">
                                <span class="menu" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                                <input type="search" name="q" value="{{ $searchTerm }}" placeholder="Title or author…"
                                    aria-label="Search by title or author">
                                <button type="submit" class="search" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <div class="as-layout">
                            {{-- Filters --}}
                            <aside class="as-filters" id="as-filters">
                                <div class="as-filters__head">
                                    <h2>Filters</h2>
                                    @if ($hasFilters)
                                        <a href="{{ route('advancedSearch') }}" class="as-clear">Clear all</a>
                                    @endif
                                </div>

                                <div class="as-field">
                                    <label for="as-sort">Sort by</label>
                                    <select name="sort" id="as-sort" onchange="this.form.submit()">
                                        <option value="popular" @selected($sort === 'popular')>Most popular</option>
                                        <option value="borrowed" @selected($sort === 'borrowed')>Most borrowed</option>
                                        <option value="title" @selected($sort === 'title')>Title (A–Z)</option>
                                        <option value="author" @selected($sort === 'author')>Author (A–Z)</option>
                                    </select>
                                </div>

                                <div class="as-field">
                                    <label for="as-language">Language</label>
                                    <select name="language" id="as-language" onchange="this.form.submit()">
                                        <option value="">Any language</option>
                                        @foreach ($languages as $lang)
                                            <option value="{{ $lang->language }}" @selected($language === $lang->language)>
                                                {{ $languageNames[$lang->language] ?? strtoupper($lang->language) }} ({{ $lang->total }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="as-field">
                                    <span class="as-label">Genres</span>
                                    @foreach ($genreGroups as $groupName => $genres)
                                        @php $openGroup = $genres->pluck('subject_cat_id')->intersect($genreIds)->isNotEmpty(); @endphp
                                        <details class="as-group" @if ($openGroup || $loop->first) open @endif>
                                            <summary>
                                                <i class="fa-solid {{ $genres->first()->group_icon }}"></i>
                                                <span>{{ $groupName }}</span>
                                                <i class="fa-solid fa-chevron-down as-chevron"></i>
                                            </summary>
                                            <div class="as-checks">
                                                @foreach ($genres as $genre)
                                                    <label class="as-check">
                                                        <input type="checkbox" name="genres[]" value="{{ $genre->subject_cat_id }}"
                                                            @checked(in_array($genre->subject_cat_id, $genreIds)) onchange="this.form.submit()">
                                                        <span class="as-check__box"><i class="fa-solid fa-check"></i></span>
                                                        <span class="as-check__name">{{ $genre->subject_name }}</span>
                                                        <span class="as-check__count">{{ $genre->books_count }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </details>
                                    @endforeach
                                </div>

                                <noscript><button type="submit" class="as-apply">Apply filters</button></noscript>
                            </aside>

                            {{-- Results --}}
                            <section class="as-results">
                                <div class="as-results__bar">
                                    <p class="as-count">
                                        <strong>{{ number_format($books->total()) }}</strong> {{ Str::plural('book', $books->total()) }}
                                        @if ($searchTerm !== '') for “{{ $searchTerm }}” @endif
                                    </p>
                                    <button type="button" class="as-toggle" onclick="document.getElementById('as-filters').classList.toggle('is-open')">
                                        <i class="fa-solid fa-sliders"></i> Filters
                                    </button>
                                </div>

                                @if ($hasFilters)
                                    <div class="as-chips">
                                        @if ($searchTerm !== '')
                                            <a class="as-chip" href="{{ $without('q') }}">“{{ $searchTerm }}” <i class="fa-solid fa-xmark"></i></a>
                                        @endif
                                        @if ($subject)
                                            <a class="as-chip" href="{{ $without('subject') }}">{{ $subject }} <i class="fa-solid fa-xmark"></i></a>
                                        @endif
                                        @foreach ($selectedGenres as $g)
                                            <a class="as-chip" href="{{ $without('genres', $g->subject_cat_id) }}">{{ $g->subject_name }} <i class="fa-solid fa-xmark"></i></a>
                                        @endforeach
                                        @if ($language)
                                            <a class="as-chip" href="{{ $without('language') }}">{{ $languageNames[$language] ?? strtoupper($language) }} <i class="fa-solid fa-xmark"></i></a>
                                        @endif
                                    </div>
                                @endif

                                @if ($books->count() > 0)
                                    <div class="book-collections">
                                        @foreach ($books as $book)
                                            <a href="{{ route('bookPage', ['slug' => $book->slug]) }}" class="book-link">
                                                <div class="card-container" title="{{ $book->title }}">
                                                    <div class="book-details">
                                                        <img src="{{ Str::startsWith($book->cover_file_path, ['http://', 'https://']) ? $book->cover_file_path : asset('storage/books/' . $book->cover_file_path) }}"
                                                            alt="{{ $book->title }} cover" class="image" loading="lazy">
                                                        <h1>{{ $book->main_title }}</h1>
                                                        <p class="card-author">{{ $book->author }}</p>
                                                    </div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>

                                    @if ($books->hasPages())
                                        <nav class="as-pager" aria-label="Pages">
                                            @if ($books->onFirstPage())
                                                <span class="as-pager__btn is-disabled"><i class="fa-solid fa-arrow-left"></i> Previous</span>
                                            @else
                                                <a class="as-pager__btn" href="{{ $books->previousPageUrl() }}"><i class="fa-solid fa-arrow-left"></i> Previous</a>
                                            @endif
                                            <span class="as-pager__info">Page {{ $books->currentPage() }} of {{ $books->lastPage() }}</span>
                                            @if ($books->hasMorePages())
                                                <a class="as-pager__btn" href="{{ $books->nextPageUrl() }}">Next <i class="fa-solid fa-arrow-right"></i></a>
                                            @else
                                                <span class="as-pager__btn is-disabled">Next <i class="fa-solid fa-arrow-right"></i></span>
                                            @endif
                                        </nav>
                                    @endif
                                @else
                                    <div class="as-empty">
                                        <div class="as-empty__icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                                        <h3>No books match that</h3>
                                        <p>Try a different spelling, search by author instead, or remove a filter.</p>
                                        <div class="as-empty__actions">
                                            <a href="{{ route('advancedSearch') }}" class="as-btn as-btn--solid">Clear filters</a>
                                            <a href="{{ route('request_book') }}" class="as-btn">Request this book</a>
                                        </div>
                                    </div>
                                @endif
                            </section>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <script>
            // Replace the native <select>s in the filter panel with themed dropdowns.
            // The real <select> stays in the form (visually hidden) so submitting works the same.
            document.querySelectorAll('.as-field select').forEach((select) => {
                const wrap = document.createElement('div');
                wrap.className = 'as-dd';
                const label = document.querySelector(`label[for="${select.id}"]`);

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'as-dd__button';
                button.setAttribute('aria-haspopup', 'listbox');
                button.setAttribute('aria-expanded', 'false');
                if (label) button.setAttribute('aria-label', label.textContent.trim());

                const list = document.createElement('ul');
                list.className = 'as-dd__list';
                list.setAttribute('role', 'listbox');

                const render = () => {
                    const current = select.options[select.selectedIndex];
                    button.innerHTML = `<span>${current.dataset.label || current.text.replace(/\s*\(\d+\)$/, '')}</span><i class="fa-solid fa-chevron-down"></i>`;
                };

                [...select.options].forEach((opt, i) => {
                    const li = document.createElement('li');
                    li.setAttribute('role', 'option');
                    li.tabIndex = -1;
                    const m = opt.text.match(/^(.*?)\s*\((\d+)\)$/);
                    li.innerHTML = m
                        ? `<span>${m[1]}</span><span class="as-dd__count">${m[2]}</span>`
                        : `<span>${opt.text}</span>`;
                    if (i === select.selectedIndex) li.setAttribute('aria-selected', 'true');
                    li.addEventListener('click', () => choose(i));
                    li.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); choose(i); }
                        if (e.key === 'ArrowDown') { e.preventDefault(); li.nextElementSibling?.focus(); }
                        if (e.key === 'ArrowUp') { e.preventDefault(); (li.previousElementSibling || button).focus(); }
                        if (e.key === 'Escape') { close(); button.focus(); }
                    });
                    list.appendChild(li);
                });

                const open = () => {
                    document.querySelectorAll('.as-dd.is-open').forEach((d) => d !== wrap && d.classList.remove('is-open'));
                    wrap.classList.add('is-open');
                    button.setAttribute('aria-expanded', 'true');
                    (list.querySelector('[aria-selected="true"]') || list.firstElementChild).focus();
                };
                const close = () => {
                    wrap.classList.remove('is-open');
                    button.setAttribute('aria-expanded', 'false');
                };
                const choose = (i) => {
                    if (select.selectedIndex !== i) {
                        select.selectedIndex = i;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    close();
                    render();
                };

                button.addEventListener('click', () => (wrap.classList.contains('is-open') ? close() : open()));
                button.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowDown') { e.preventDefault(); open(); }
                });
                document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) close(); });

                select.classList.add('as-dd__native');
                select.tabIndex = -1;
                select.parentNode.insertBefore(wrap, select);
                wrap.append(button, list, select);
                render();
            });
        </script>
    @endsection
</body>

</html>
