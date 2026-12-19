<?php

namespace App\Http\Controllers;
// ----------------------------------
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Sessions;
// ----------------------------------
use App\Models\ToReadList; // J - 4/28/2025
use App\Models\BorrowedBook; // J - 4/28/2025
use App\Models\Book;
use App\Models\Review;

class BookController extends Controller
{
    /**
     * Display categorized books on the homepage.
     */

    //  public function index()
    //  {
    //      $books = [
    //          'Trending' => $this->placeholderBooks('Book'),
    //          'Textbooks' => $this->placeholderBooks('Textbook'),
    //          'Fiction' => $this->placeholderBooks('Fiction'),
    //      ];

    //      return view('home', compact('books'));
    //  }

    /**
     * Generate placeholder book data.
     */
    // private function placeholderBooks(string $prefix): array
    // {
    //     return collect(range(1, 4))->map(function ($i) use ($prefix) {
    //         return [
    //             'title' => "$prefix $i",
    //             'image' => 'https://via.placeholder.com/150',
    //         ];
    //     })->toArray();
    // }

    public function index()
    {
        $books = [
            'Trending' => [
                ['title' => 'Book 1', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Book 2', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Book 3', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Book 4', 'image' => 'https://via.placeholder.com/150'],
            ],
            'Textbooks' => [
                ['title' => 'Textbook 1', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Textbook 2', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Textbook 3', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Textbook 4', 'image' => 'https://via.placeholder.com/150'],
            ],
            'Fiction' => [
                ['title' => 'Fiction 1', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Fiction 2', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Fiction 3', 'image' => 'https://via.placeholder.com/150'],
                ['title' => 'Fiction 4', 'image' => 'https://via.placeholder.com/150'],
            ],
        ];
        return view('home', compact('books')); //Pass data to Blade template
    }

    // ===========================================================

    /**
     * Add a book to the authenticated user's wishlist.
     */
    public function addToWishlist($id)
    {
        //Checks if the user is logged before processing add to wishlist (5/07/2025)
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['message' => 'Please log in to add to wishlist.']);
        }
        $user_id = Auth::id();

        // Add to 'to_read_list'
        ToReadList::create([
            'book_id' => $id,
            'user_id' => $user_id,
            'date_added' => now(),
        ]);

        Log::info('User ID adding book to read list: ' . $user_id);


        // Return a response (could be redirect or success message)
        return redirect()->back()->with('success', 'Book added to your wishlist!');
    }

    /**
     * Remove a book from the authenticated user's wishlist.
     */
    public function removeFromWishlist($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['message' => 'Please log in to remove from wishlist.']);
        }

        $user_id = Auth::id();

        // Find and delete the matching wishlist entry
        ToReadList::where('book_id', $id)
            ->where('user_id', $user_id)
            ->delete();

        return redirect()->back()->with('success', 'Book removed from your wishlist.');
    }

    /**
     * Borrow a book and log the borrowing event.
     */
    public function borrowBook($id)
    {
        //Checks if the user is logged before processing borrowing (5/07/2025)
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['message' => 'Please log in to borrow books.']);
        }

        $user = Auth::user();
        // $user_id = $user->id;
        $user_id = Auth::id();
        Log::info('User ID borrowing book: ' . $user_id);


        $book = Book::find($id);
        if (!$book || !$book->is_available) {
            return redirect()->back()->withErrors(['borrow' => 'This book has no free download, so it can\'t be borrowed.']);
        }
        if (BorrowedBook::where('book_id', $id)->where('user_id', $user_id)->exists()) {
            return redirect()->back()->with('success', 'You already borrowed this book. It\'s ready to download.');
        }

        // Add to 'borrowed_book'
        BorrowedBook::create([
            'book_id' => $id,
            'user_id' => $user_id,
            'date_borrowed' => now(),
        ]);

        // Return a response (could be redirect or success message)
        return redirect()->back()->with('success', 'Book borrowed successfully!');
    }

    /**
     * Display an individual book page and check if it's on the user's wishlist.
     */
    public function show(Book $book)
    {
        $user = Auth::user();

        // Check if the book is in the user's wishlist
        $alreadyInWishlist = ToReadList::where('book_id', $book->book_id)
            ->where('user_id', $user->id)
            ->exists();

        return view('book_page', compact('book', 'alreadyInWishlist'));
    }


    public function submitReview(Request $request, Book $book)
    {
        // dd($request->all());

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:10000',
        ]);

        // Process review data
        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->book_id, // Use $book->book_id here
            'rating_score' => $request->rating,
            'review_text' => $request->review,
        ]);

        return redirect()->back()->with('success', 'Review successful!');
    }
}
