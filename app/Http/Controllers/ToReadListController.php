<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ToReadList;

class ToReadListController extends Controller
{
    public function addToReadList(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->id;
        $bookId = $request->input('book_id');

        // Get the current max read_list_id
        $maxId = ToReadList::max('read_list_id');

        // Set the new ID
        $newId = $maxId ? $maxId + 1 : 1;

        // Insert the new record
        ToReadList::create([
            'read_list_id' => $newId,
            'user_id' => $user_id,
            'book_id' => $bookId,
            'date_added' => now(),
        ]);

        return back()->with('success', 'Added to your reading list.');
    }
}
