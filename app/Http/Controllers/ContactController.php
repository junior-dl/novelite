<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:160',
            'message' => 'required|string|max:5000',
        ], [
            'name.required'    => 'Please tell us your name.',
            'email.required'   => 'We need your email to reply.',
            'subject.required' => 'Please add a subject.',
            'message.required' => 'Your message is empty.',
        ]);

        ContactMessage::create($validated + ['user_id' => Auth::id()]);

        return back()->with('success', 'Thanks! Your message was sent. We\'ll reply to ' . $validated['email'] . '.');
    }
}
