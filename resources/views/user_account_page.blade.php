<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | NoveLite</title>

    {{-- CSS --}}
    <link href="/css/user_account_page.css" rel="stylesheet">
    <link href="/css/user_account_page_responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    @extends('layouts.layout')

    @section('content')
    <main>
        <div class="container">
            {{-- BREADCRUMBS ------------------------- --}}
            <div class="breadcrumbs">
                {{-- <a href="{{ route('home') }}">Home</a> / --}}
                <span>My Account </span>
            </div>

            {{-- MAIN SECTION ------------------------- --}}
            <div class="main_section">
                {{-- SECTION 1 -------------------------- --}}
                <div class="section1">
                    <div class="ss1">

                        {{-- PROFILE IMAGE -------------------------- --}}
                        <div class="image">
                            {{-- !! check if the profile picture is a URL --}}
                            @php
                                $profilePicture = $user->profile_picture_path;
                                $isUrl = filter_var($profilePicture, FILTER_VALIDATE_URL);
                            @endphp

                            <img src="{{ $isUrl ? $profilePicture : asset( $profilePicture) }}" alt="Profile Picture" class="profile_image" id="profileImage">

                            {{-- show the button when hovering over the profile picture --}}
                            <div class="edit-profile-picture-overlay">
                                <button type="button" class="edit-btn" onclick="openProfilePictureModal()">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </div>
                        </div>

                        {{-- The Modal for Profile Picture Upload --}}
                        <div id="profilePictureModal" class="modal">
                            <div class="modal-content">
                                <span class="close-button" onclick="closeProfilePictureModal()">&times;</span>
                                <h2>Edit Profile Picture</h2>
                                <form action="{{ route('account.updateProfilePicture') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div>
                                        <label for="profile_picture_upload">Upload Image:</label>
                                        <input type="file" name="profile_picture_upload" id="profile_picture_upload" accept="image/*">
                                        {{-- <small class="form-text text-muted">Choose an image file from your computer.</small> --}}
                                    </div>

                                    <div style="margin-top: 10px;">
                                        <label for="profile_picture_url">Or enter image URL:</label>
                                        <input type="text" name="profile_picture_url" id="profile_picture_url" placeholder="Enter image URL">
                                        <small class="form-text text-muted">Paste the URL of an image online.</small>
                                    </div>

                                    <div style="margin-top: 15px;">
                                        <button type="submit" class="edit-btn"><i class="fa-solid fa-save"></i> Save</button>
                                        <button type="button" class="edit-btn" onclick="closeProfilePictureModal()"><i class="fa-solid fa-xmark"></i> Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- USERNAME -------------------------- --}}
                        <div id="usernameSection">
                            <div id="usernameDisplay">
                                <p class="user_name" id="usernameField">{{ $user->username }}</p>

                                <button type="button" class="edit-btn" onclick="toggleEdit('username')"><i class="fa-solid fa-pen-to-square"></i> Edit Username</button>
                            </div>

                            <form action="{{ route('account.updateUsername') }}" method="POST" id="usernameForm" style="display:none;">
                                @csrf

                                <input type="text" name="username" value="{{ $user->username }}" class="usernameInput">
                                <button type="submit" class="edit-btn"><i class="fa-solid fa-save"></i> Save</button>
                                <button type="button" class="edit-btn" onclick="cancelEdit('username')"><i class="fa-solid fa-xmark"></i> Cancel</button>
                            </form>
                        </div>

                        {{-- LOGOUT -------------------------- --}}
                        {{-- <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="logOut"><i class="fa-solid fa-right-from-bracket"></i> Log out</button>
                        </form> --}}

                        {{-- DELETE ACCOUNT -------------------------- --}}
                        <form action="{{ route('account.delete') }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="deleteAccount"><i class="fa-regular fa-circle-xmark"></i> Delete Account</button>
                        </form>
                        {{-- THEME CHANGER ------------------------------}}
                        <form method="POST" action="{{ route('theme.change') }}">
                            @csrf
                            <label>Theme:</label>
                            <select name="theme" onchange="this.form.submit()" class="theme-select">
                                <option value="default" {{ session('theme') === null ? 'selected' : '' }}>Default</option>
                                <option value="calm" {{ session('theme') === 'calm' ? 'selected' : '' }}>Calm</option>
                                <option value="cozy" {{ session('theme') === 'cozy' ? 'selected' : '' }}>Cozy</option>
                            </select>
                        </form>
                    </div>


                    <div class="ss2">
                        <h1 class="header">Personal Information</h1>

                        {{-- EMAIL-------------------------- --}}
                        <div class="email" id="emailSection">
                            <div id="emailDisplay">
                                <div class="emailField">
                                    <p class="field_header">Email</p>
                                    <p id="emailField">{{ $user->email }}</p>
                                </div>
                                <button type="button" class="edit-btn" onclick="toggleEdit('email')"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                            </div>
                            <form action="{{ route('account.updateEmail') }}" method="POST" id="emailForm" style="display:none;">
                                @csrf
                                <p class="field_header" style="display:inline-block">Email</p>
                                <input type="email" name="email" value="{{ $user->email }}">
                                <button type="submit" class="edit-btn"><i class="fa-solid fa-save"></i> Save</button>
                                <button type="button" class="edit-btn" onclick="cancelEdit('email')"><i class="fa-solid fa-xmark"></i> Cancel</button>
                            </form>
                        </div>

                        {{-- PASSWORD -------------------------- --}}
                        <div class="password" id="passwordSection">
                            <div id="passwordDisplay">
                                <div class="passwordField">
                                    <p class="field_header">Password</p>
                                    <p id="passwordField" class="passwordField">{{ str_repeat('•', strlen($user->password)) }}</p>
                                </div>
                                <button type="button" class="edit-btn" onclick="toggleEdit('password')"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
                            </div>
                            <form action="{{ route('account.updatePassword') }}" method="POST" id="passwordForm" style="display:none;">
                                @csrf
                                <p class="field_header">Password</p>
                                <input type="password" name="current_password" placeholder="Current Password" required>
                                <input type="password" name="new_password" placeholder="New Password" required>
                                <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" required>
                                <button type="submit" class="edit-btn"><i class="fa-solid fa-save"></i> Save</button>
                                <button type="button" class="edit-btn" onclick="cancelEdit('password')"><i class="fa-solid fa-xmark"></i> Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>


                {{-- SECTION 2 -------------------------- --}}
                <div class="section2">
                    {{-- To Read List --}}
                    <div class="toReadList">
                        <h1 class="header">To Read List</h1>

                        {{-- Cards --}}
                        @foreach($user->toReadList as $toRead)
                            <a href="{{ route('bookPage', ['slug' => $toRead->book->slug]) }}" class="item_card_link">
                                <div class="card">
                                    <div class="image">
                                        <img src="{{ asset($toRead->book->cover_file_path) }}" alt="">
                                    </div>
                                    <div class="details">
                                        <div class="book_details">
                                            <p class="title">{{ $toRead->book->main_title }}</p>
                                            <p class="author">{{ $toRead->book->author }}</p>
                                        </div>
                                        {{-- <button>Borrow</button> --}}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Borrowed Books --}}
                    <div class="borrowedBooks">
                        <h1 class="header">Borrowed Books</h1>

                        {{-- Cards --}}
                        @foreach ($user->borrowedBooks as $borrowed)
                        <a href="{{ route('bookPage', ['slug' => $borrowed->book->slug]) }}" class="item_card_link">
                            <div class="card">
                                <div class="image">
                                    <img src="{{ asset($borrowed->book->cover_file_path) }}" alt="">
                                </div>
                                <div class="details">
                                    <p class="title">{{ $borrowed->book->main_title }}</p>
                                    <p class="author">{{ $borrowed->book->author }}</p>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
    @endsection

    <script>
        function toggleEdit(field) {
        const form = document.getElementById(field + 'Form');
        const displayDiv = document.getElementById(field + 'Display');
        const displayChildren = displayDiv.querySelectorAll(':scope > *'); // Select direct children

        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            displayChildren.forEach(child => {
                if (child !== form) {
                    child.style.display = 'none';
                }
            });
        } else {
            form.style.display = 'none';
            displayChildren.forEach(child => {
                child.style.display = 'block';
            });
        }
    }

    function cancelEdit(field) {
        const form = document.getElementById(field + 'Form');
        const displayDiv = document.getElementById(field + 'Display');
        const displayChildren = displayDiv.querySelectorAll(':scope > *'); // Select direct children

        form.style.display = 'none';
        displayChildren.forEach(child => {
            child.style.display = 'block';
        });
    }

    function openProfilePictureModal() {
        const modal = document.getElementById("profilePictureModal");
        modal.style.display = "block";
    }

    function closeProfilePictureModal() {
        const modal = document.getElementById("profilePictureModal");
        modal.style.display = "none";
    }

    // Close the modal if the user clicks outside of it
    window.onclick = function(event) {
        const modal = document.getElementById("profilePictureModal");
        if (event.target === modal) {
            modal.style.display = "none";
        }
    }
    </script>


</body>

</html>