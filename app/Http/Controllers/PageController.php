<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

// Models
use App\Models\Collection_Page;
use App\Models\SubjectCategory;
use App\Models\Books_Page;
use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\User;
use App\Models\ToReadList;



class PageController extends Controller
{
    //HOMEPAGE
    public function home()
    {
        // The three rows change only when Bookverse imports books, so keep them for 10 minutes.
        [$trending_books, $arts_books, $fiction_books] = \Illuminate\Support\Facades\Cache::remember('home:rows:v1', 600, fn () => [
            Book::with('subjectCategories:subject_category.subject_cat_id')->orderByDesc('download_count')->limit(18)->get(),
            Book::with('subjectCategories:subject_category.subject_cat_id')->whereHas('subjectCategories', fn ($q) => $q->where('category', 'arts'))->orderByDesc('download_count')->limit(18)->get(),
            Book::with('subjectCategories:subject_category.subject_cat_id')->whereHas('subjectCategories', fn ($q) => $q->where('category', 'fiction'))->orderByDesc('download_count')->limit(18)->get(),
        ]);

        return view('home', compact('trending_books', 'arts_books', 'fiction_books'));
    }

    //CONTACT US PAGE
    public function contact()
    {
        return view('contact');
    }

    // Live numbers for the About page (no made-up stats)
    private function siteStats(): array
    {
        return [
            'books' => Book::count(),
            'downloadable' => Book::where('is_available', true)->count(),
            'genres' => SubjectCategory::has('books')->count(),
            'languages' => Book::distinct()->count('language'),
        ];
    }

    //ABOUT US PAGE
    public function aboutUs()
    {
        $stats = $this->siteStats();
        $covers = $this->authCovers();
        return view('about_us', compact('stats', 'covers'));
    }

    //LOGIN PAGE
    public function login()
    {
        $covers = $this->authCovers();
        return view('login', compact('covers'));
    }

    //SIGNUP PAGE
    public function signup()
    {
        $covers = $this->authCovers();
        return view('signup', compact('covers'));
    }

    // A few popular covers for the login/signup side panel
    private function authCovers()
    {
        return Book::whereNotNull('cover_file_path')
            ->where('cover_file_path', 'like', 'http%')
            ->orderByDesc('download_count')
            ->limit(3)
            ->get(['book_id', 'title', 'cover_file_path']);
    }

    //POPULAR/TRENDING BOOKS PAGE
    public function trending_books()
    {
        $trending_books = Book::with('subjectCategories:subject_category.subject_cat_id')->orderByDesc('download_count')->limit(24)->get();

        return view('trending_page', compact('trending_books'));
    }

    //Handle Login
    public function handleLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'You are logged in!');
        }

        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'That email and password don\'t match an account.',
        ]);
    }

    //Handle Signup
    public function handleSignup(Request $request)
    {
        
        $request->validate([
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'times_borrowed' => 0, //Manually set the default value for new users
            'profile_picture_path' => 'https://placehold.co/550x550',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Account created and logged in');

        //catch any exceptions and return an error message
        return back()->withErrors(['signup_error'  => 'An error occurred while creating your account. Please Try again later']);
        
    }

    //Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully');
    }

    //ADVANCED SEARCH PAGE
    // public function advancedSearch()
    // {
    //     return view('advanced_search');
    // }

    public function accountPage()
    {
        $user = Auth::user();

        $toRead = $user->toReadList()->with('book')->orderByDesc('date_added')->get()->filter(fn ($r) => $r->book);
        $borrowed = $user->borrowedBooks()->with('book')->orderByDesc('date_borrowed')->get()->filter(fn ($r) => $r->book);
        $reviewCount = $user->reviews()->count();
        $theme = session('theme') ?? request()->cookie('theme', 'default');

        $isAdmin = (bool) $user->is_admin;
        $tab = $isAdmin && in_array(request('tab'), ['messages', 'requests'], true) ? request('tab') : 'library';
        $messages = $isAdmin ? \App\Models\ContactMessage::orderByRaw('handled_at IS NOT NULL')->orderByDesc('created_at')->get() : collect();
        $requests = $isAdmin ? \App\Models\BookRequest::orderByRaw('handled_at IS NOT NULL')->orderByDesc('created_at')->get() : collect();

        return view('user_account_page', compact('user', 'toRead', 'borrowed', 'reviewCount', 'theme', 'isAdmin', 'tab', 'messages', 'requests'));
    }

    public function advancedSearch(Request $request)
    {
        $searchTerm = trim((string) $request->input('q', ''));
        $subject = is_string($request->input('subject')) ? $request->input('subject') : null; // exact Gutenberg subject
        $genreIds = array_values(array_filter(array_map('intval', (array) $request->input('genres', []))));
        $language = is_string($request->input('language')) ? $request->input('language') : null;
        $sort = in_array($request->input('sort'), ['popular', 'title', 'author', 'borrowed'], true) ? $request->input('sort') : 'popular';

        $query = Book::query();

        if ($searchTerm !== '') {
            // Title or author, case-insensitive
            $query->where(fn ($q) => $q->where('title', 'ilike', "%{$searchTerm}%")
                ->orWhere('author', 'ilike', "%{$searchTerm}%"));
        }
        if ($subject) {
            $query->whereRaw('subjects @> ?::jsonb', [json_encode([$subject])]);
        }
        if ($genreIds) {
            $query->whereHas('subjectCategories', fn ($q) => $q->whereIn('subject_category.subject_cat_id', $genreIds));
        }
        if ($language) {
            $query->where('language', $language);
        }

        match ($sort) {
            'title' => $query->orderBy('title'),
            'author' => $query->orderBy('author'),
            'borrowed' => $query->orderByDesc('times_borrowed')->orderByDesc('download_count'),
            default => $query->orderByDesc('download_count'),
        };

        $books = $query->paginate(24)->withQueryString();

        // Sidebar data: genres grouped with counts, and the languages that actually exist
        $genreGroups = SubjectCategory::query()
            ->whereNotNull('group_name')
            ->withCount('books')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($g) => $g->books_count > 0)
            ->groupBy('group_name');

        $languages = Book::query()
            ->select('language')
            ->selectRaw('count(*) as total')
            ->groupBy('language')
            ->orderByDesc('total')
            ->get();

        $selectedGenres = SubjectCategory::whereIn('subject_cat_id', $genreIds)->get();

        return view('advanced_search', compact(
            'books', 'searchTerm', 'subject', 'genreIds', 'language', 'sort',
            'genreGroups', 'languages', 'selectedGenres'
        ));
    }

    //FREQUENTLY ASKED QUESTIONS PAGE
    public function faq()
    {
        return view('faq');
    }

    //REQUEST A BOOK PAGE
    public function request_book()
    {
        $genres = SubjectCategory::whereNotNull('group_name')->orderBy('sort_order')->pluck('subject_name')->unique()->values();
        return view('request_book', compact('genres'));
    }


    // COLLECTION -> COLLECTION RESULTS -> BOOK PAGE

    //COLLECTION SUBJECTS PAGE
    public function collection()
    {
        // Grouped, with live book counts (empty subjects stay listed but muted)
        $groups = SubjectCategory::query()
            ->whereNotNull('group_name')
            ->withCount('books')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group_name');

        $totalBooks = Book::count();

        return view('collection', compact('groups', 'totalBooks'));
    }

    // COLLECTION RESULTS
    public function showBooksBySubjectBySlug(string $slug)
    {
        $subject = Collection_Page::where('slug', $slug)->firstOrFail();
        $books = $subject->books()
            ->select('book.book_id', 'book.slug', 'book.title', 'book.author', 'book.cover_file_path')
            ->orderByDesc('book.download_count')
            ->paginate(24);

        return view('collectionPage', compact('subject', 'books'));
    }

    // BOOK PAGE
    // public function bookPage(string $slug, Request $request)
    // {
    //     if (Auth::check()) {
    //         Log::info('User is logged in:', ['user_id' => Auth::id()]);
    //     } else {
    //         Log::info('No user is logged in.');
    //     }

    //     // Get the book with its related categories and reviews
    //     $book = Book::where('slug', $slug)
    //         ->with(['subjectCategories', 'reviews'])
    //         ->firstOrFail();

    //     // Extract the reviews (required for the compact call)
    //     $reviews = $book->reviews;

    //     // Initialize the currentSubject variable
    //     $currentSubject = SubjectCategory::find($request->query('sid')) ?? new SubjectCategory();

    //     // Get related subjects based on the book's category
    //     $relatedSubjects = $book->subjectCategories;

    //     // Get book recommendations based on related subjects
    //     $recommendations = Book::whereHas('subjectCategories', function ($query) use ($book) {
    //         $subjectIds = $book->subjectCategories->pluck('subject_cat_id');
    //         $query->whereIn('book_related_subjects.subject_cat_id', $subjectIds);
    //     })
    //         ->where('book_id', '!=', $book->book_id)
    //         ->inRandomOrder()
    //         ->limit(10)
    //         ->get();

    //     // Get the authenticated user
    //     $user = Auth::user();
    //     $user_id = Auth::id();

    //     $userHasBorrowed = false;
    //     $alreadyInWishlist = false;

    //     if ($user) {
    //         $userHasBorrowed = BorrowedBook::where('book_id', $book->book_id)
    //             ->where('user_id', $user_id)
    //             ->exists();

    //         $alreadyInWishlist = ToReadList::where('book_id', $book->book_id)
    //             ->where('user_id', $user_id)
    //             ->exists();
    //     }


    //     // Return the view with the necessary data
    //     return view('book_page', compact(
    //         'book',
    //         'relatedSubjects',
    //         'recommendations',
    //         'currentSubject',
    //         'reviews',
    //         'userHasBorrowed',
    //         'alreadyInWishlist'
    //     ));
    // }

    public function bookPage(string $slug, Request $request)
    {
        if (Auth::check()) {
            Log::info('User is logged in:', ['user_id' => Auth::id()]);
        } else {
            Log::info('No user is logged in.');
        }

        // Get the book with its related categories and reviews, explicitly selecting slug for subjectCategories
        $book = Book::where('slug', $slug)
            ->with(['subjectCategories:subject_cat_id,slug,subject_name', 'reviews.user'])
            ->firstOrFail();

        // Extract the reviews (required for the compact call)
        $reviews = $book->reviews;

        // Set the currentSubject, prioritizing sid if present
        // Only trust ?sid= if the book is actually in that subject (stale links shouldn't mislabel it)
        $currentSubject = $book->subjectCategories->firstWhere('subject_cat_id', (int) $request->query('sid'))
            ?? $book->subjectCategories->first()
            ?? null;

        // Get related subjects based on the book's category
        $relatedSubjects = $book->subjectCategories;

        // Get book recommendations based on related subjects
        $recommendations = Book::whereHas('subjectCategories', function ($query) use ($book) {
            $subjectIds = $book->subjectCategories->pluck('subject_cat_id');
            $query->whereIn('book_related_subjects.subject_cat_id', $subjectIds);
        })
            ->where('book_id', '!=', $book->book_id)
            ->with('subjectCategories:subject_category.subject_cat_id')
            ->orderByDesc('download_count')
            ->limit(30)
            ->get()
            ->shuffle()
            ->take(10);

        // Get the authenticated user
        $user = Auth::user();
        $user_id = Auth::id();

        $userHasBorrowed = false;
        $alreadyInWishlist = false;

        if ($user) {
            $userHasBorrowed = BorrowedBook::where('book_id', $book->book_id)
                ->where('user_id', $user_id)
                ->exists();

            $alreadyInWishlist = ToReadList::where('book_id', $book->book_id)
                ->where('user_id', $user_id)
                ->exists();
        }


        // Return the view with the necessary data
        return view('book_page', compact(
            'book',
            'relatedSubjects',
            'recommendations',
            'currentSubject',
            'reviews',
            'userHasBorrowed',
            'alreadyInWishlist'
        ));
    }


    // public function showSubjects()
    // {
    //     // Retrieve all subjects
    //     $subjects = Collection_Page::all();
    //     return view('collection', compact('subjects'));
    // }
}
