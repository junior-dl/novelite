<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
// ----------------------------------
use App\Models\User; // Make sure to import your User model
use App\Models\BorrowedBook; // Import the BorrowedBook model
use App\Models\ToReadList; // Import the ToReadList model


class UserAccountController extends Controller
{


    public function show()
    {
        // $user = Auth::user()->load('toReadList.book', 'borrowedBooks.book');
        // $user = User::with('toReadList.book', 'borrowedBooks.book')->find(1);


        $user = User::with('toReadList.book.subjectCategories', 'borrowedBooks.book.subjectCategories')->find(Auth::id());


        return view('accountPage', compact('user'));
    }




    // Update email
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors(['auth' => 'You need to log in first.']);
        }

        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('success', 'Email updated successfully!');
    }


    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|min:8',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if the current password matches
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update the password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    // Delete account
    public function deleteAccount()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->delete();

        return redirect()->route('home')->with('success', 'Account deleted successfully!');
    }

    public function updateUsername(Request $request)
    {
        $userId = Auth::id();
        $request->validate([
            'username' => 'required|string|unique:users,username,' . $userId . ',user_id'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->username = $request->username;
        $user->save();

        return redirect()->back()->with('success', 'Username updated successfully!');
    }

    public function updateProfilePicture(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->hasFile('profile_picture_upload')) {
            $request->validate([
                'profile_picture_upload' => 'required|image|max:2048'
            ]);

            // Get the original extension (e.g. jpg, png)
            $extension = $request->file('profile_picture_upload')->getClientOriginalExtension();

            // Build a filename like "username.jpg"
            $filename = $user->username . '.' . $extension;

            $path = $request->file('profile_picture_upload')->storeAs(
                'profile_pictures',
                $filename,
                'public'
            );

            // Save path to DB
            $user->profile_picture_path = 'storage/' . $path;
        } elseif ($request->filled('profile_picture_url')) {
            $request->validate([
                'profile_picture_url' => 'required|url'
            ]);
            $user->profile_picture_path = $request->profile_picture_url;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile picture updated.');
    }

    // public function updateProfilePicture(Request $request)
    //     {
    //         /** @var \App\Models\User $user */
    //         $user = Auth::user(); // Ensure you're accessing the authenticated user

    //         if ($request->picture_type === 'upload') {
    //             $request->validate([
    //                 'profile_picture' => 'required|image|max:2048'
    //             ]);
    //             $path = $request->file('profile_picture')->store('profile_pictures', 'public');
    //             $user->profile_picture_path = 'storage/' . $path; // Save the file path in profile_picture_path
    //         } elseif ($request->picture_type === 'url') {
    //             $request->validate([
    //                 'profile_picture_url' => 'required|url'
    //             ]);
    //             $user->profile_picture_path = $request->profile_picture_url; // Save the URL in profile_picture_path
    //         }

    //         $user->save();

    //         return redirect()->back()->with('success', 'Profile picture updated.');
    //     }
    // }
}
