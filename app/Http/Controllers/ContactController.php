<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ], [
            'name.required' => 'Please provide your name.',
            'email.required' => 'We need your email to respond.',
            'subject.required' => 'Please provide a subject for your message.',
            'message.required' => 'Your message is required.',
        ]);        

        $subject = "NOVELITE: {$validated['subject']}";

        $body = "NAME: " . htmlspecialchars($validated['name']) . "\nEMAIL: " . htmlspecialchars($validated['email']) . "\n\nMESSAGE:\n" . htmlspecialchars($validated['message']);

        Mail::raw($body, function ($mail) use ($validated, $subject) {
            $mail->to('drahcir1109@gmail.com')
                 ->subject($subject)
                 ->replyTo($validated['email']);
        });

        return response()->json(['success' => true]);
    }
}
