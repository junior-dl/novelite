<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use Illuminate\Http\Request;

class BookRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'email' => 'required|email',
            'info' => 'nullable|string|max:2000',
            
        ]);

        BookRequest::create($request->only(['title', 'author', 'genre', 'email', 'info']));

        return back()->with('success', 'Request received! We\'ll look for “' . $request->title . '” and add it if it\'s available.');
    }
}
