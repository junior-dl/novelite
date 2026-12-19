<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | NoveLite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="/css/profile_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/profile_refresh.css')) }}" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <span class="breadcrumb-current">Profile</span>
                </div>

                <div class="main_section pf">

                    @if (session('success'))
                        <div class="pf-flash" role="status"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="pf-flash pf-flash--error" role="alert"><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</div>
                    @endif

                    {{-- ================= HERO ================= --}}
                    <section class="pf-hero">
                        <button type="button" class="pf-avatar" onclick="pfOpen('pf-photo')" aria-label="Change profile picture">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="">
                            @else
                                <span>{{ $user->initial }}</span>
                            @endif
                            <span class="pf-avatar__edit"><i class="fa-solid fa-camera"></i></span>
                        </button>

                        <div class="pf-hero__info">
                            <h1>{{ $user->username }}</h1>
                            <p class="pf-hero__meta">
                                <i class="fa-regular fa-envelope"></i> {{ $user->email }}
                                @if ($user->created_at)
                                    <span class="pf-dot">·</span> Joined {{ $user->created_at->format('F Y') }}
                                @endif
                            </p>
                        </div>

                        <div class="pf-stats">
                            <a href="#borrowed" class="pf-stat"><strong>{{ $borrowed->count() }}</strong><span>Borrowed</span></a>
                            <a href="#to-read" class="pf-stat"><strong>{{ $toRead->count() }}</strong><span>To read</span></a>
                            <div class="pf-stat"><strong>{{ $reviewCount }}</strong><span>{{ Str::plural('Review', $reviewCount) }}</span></div>
                        </div>
                    </section>

                    @if ($isAdmin)
                        @php
                            $openMessages = $messages->whereNull('handled_at')->count();
                            $openRequests = $requests->whereNull('handled_at')->count();
                        @endphp
                        <nav class="pf-tabs" aria-label="Profile sections">
                            <a href="{{ route('accountPage') }}" class="pf-tab {{ $tab === 'library' ? 'is-active' : '' }}"><i class="fa-solid fa-book-bookmark"></i> My library</a>
                            <a href="{{ route('accountPage', ['tab' => 'messages']) }}" class="pf-tab {{ $tab === 'messages' ? 'is-active' : '' }}">
                                <i class="fa-regular fa-envelope"></i> Messages
                                @if ($openMessages)<span class="pf-tab__badge">{{ $openMessages }}</span>@endif
                            </a>
                            <a href="{{ route('accountPage', ['tab' => 'requests']) }}" class="pf-tab {{ $tab === 'requests' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-book-medical"></i> Book requests
                                @if ($openRequests)<span class="pf-tab__badge">{{ $openRequests }}</span>@endif
                            </a>
                        </nav>
                    @endif

                    @if ($tab === 'messages')
                        <section class="pf-inbox">
                            <h2><i class="fa-regular fa-envelope"></i> Contact messages</h2>
                            @forelse ($messages as $m)
                                <article class="pf-item {{ $m->handled_at ? 'is-done' : '' }}">
                                    <header class="pf-item__head">
                                        <div>
                                            <strong>{{ $m->subject }}</strong>
                                            <p class="pf-item__meta">
                                                {{ $m->name }} · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                                                @if ($m->user_id) · <span class="pf-chip">Member</span> @endif
                                                · {{ optional($m->created_at)->diffForHumans() }}
                                            </p>
                                        </div>
                                        <form method="POST" action="{{ route('admin.toggle', ['type' => 'messages', 'id' => $m->id]) }}">
                                            @csrf
                                            <button type="submit" class="pf-btn {{ $m->handled_at ? 'pf-btn--ghost' : 'pf-btn--soft' }}">
                                                @if ($m->handled_at) <i class="fa-solid fa-rotate-left"></i> Reopen @else <i class="fa-solid fa-check"></i> Mark done @endif
                                            </button>
                                        </form>
                                    </header>
                                    <p class="pf-item__body">{{ $m->message }}</p>
                                </article>
                            @empty
                                <div class="pf-empty"><i class="fa-regular fa-envelope-open"></i><p>No messages yet. Anything sent from the Contact page shows up here.</p></div>
                            @endforelse
                        </section>
                    @elseif ($tab === 'requests')
                        <section class="pf-inbox">
                            <h2><i class="fa-solid fa-book-medical"></i> Book requests</h2>
                            @forelse ($requests as $r)
                                <article class="pf-item {{ $r->handled_at ? 'is-done' : '' }}">
                                    <header class="pf-item__head">
                                        <div>
                                            <strong>{{ $r->title }}</strong> <span class="pf-item__by">by {{ $r->author }}</span>
                                            <p class="pf-item__meta">
                                                <span class="pf-chip">{{ $r->genre }}</span>
                                                · <a href="mailto:{{ $r->email }}">{{ $r->email }}</a>
                                                · {{ optional($r->created_at)->diffForHumans() }}
                                            </p>
                                        </div>
                                        <form method="POST" action="{{ route('admin.toggle', ['type' => 'requests', 'id' => $r->id]) }}">
                                            @csrf
                                            <button type="submit" class="pf-btn {{ $r->handled_at ? 'pf-btn--ghost' : 'pf-btn--soft' }}">
                                                @if ($r->handled_at) <i class="fa-solid fa-rotate-left"></i> Reopen @else <i class="fa-solid fa-check"></i> Mark done @endif
                                            </button>
                                        </form>
                                    </header>
                                    @if ($r->info)<p class="pf-item__body">{{ $r->info }}</p>@endif
                                </article>
                            @empty
                                <div class="pf-empty"><i class="fa-solid fa-book-medical"></i><p>No book requests yet.</p></div>
                            @endforelse
                        </section>
                    @else
                    {{-- ================= BOOKS ================= --}}
                    @foreach ([
                        ['id' => 'borrowed', 'title' => 'Borrowed books', 'icon' => 'fa-book-open', 'items' => $borrowed,
                         'empty' => 'Books you borrow show up here, ready to download.'],
                        ['id' => 'to-read', 'title' => 'To read', 'icon' => 'fa-heart', 'items' => $toRead,
                         'empty' => 'Tap “Add to read list” on any book to save it for later.'],
                    ] as $shelf)
                        <section class="pf-shelf" id="{{ $shelf['id'] }}">
                            <div class="pf-shelf__head">
                                <h2><i class="fa-solid {{ $shelf['icon'] }}"></i> {{ $shelf['title'] }}</h2>
                                <span class="pf-shelf__count">{{ $shelf['items']->count() }}</span>
                            </div>

                            @if ($shelf['items']->count())
                                <div class="book-collections">
                                    @foreach ($shelf['items'] as $item)
                                        @php $b = $item->book; @endphp
                                        <a href="{{ route('bookPage', ['slug' => $b->slug]) }}" class="book-link">
                                            <div class="card-container" title="{{ $b->title }}">
                                                <div class="book-details">
                                                    <img src="{{ Str::startsWith($b->cover_file_path, ['http://', 'https://']) ? $b->cover_file_path : asset('storage/books/' . $b->cover_file_path) }}"
                                                        alt="{{ $b->title }} cover" class="image" loading="lazy">
                                                    <h1>{{ $b->main_title }}</h1>
                                                    <p class="card-author">{{ $b->author }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="pf-empty">
                                    <i class="fa-solid {{ $shelf['icon'] }}"></i>
                                    <p>{{ $shelf['empty'] }}</p>
                                    <a href="{{ route('advancedSearch') }}" class="pf-btn pf-btn--soft">Browse books</a>
                                </div>
                            @endif
                        </section>
                    @endforeach

                    {{-- ================= SETTINGS ================= --}}
                    <section class="pf-settings" id="settings">
                        <h2><i class="fa-solid fa-gear"></i> Account settings</h2>

                        <div class="pf-rows">
                            {{-- Username --}}
                            <div class="pf-row" data-row="username">
                                <div class="pf-row__view">
                                    <div><span class="pf-label">Username</span><span class="pf-value">{{ $user->username }}</span></div>
                                    <button type="button" class="pf-btn pf-btn--ghost" onclick="pfEdit('username')"><i class="fa-solid fa-pen"></i> Edit</button>
                                </div>
                                <form class="pf-row__edit" method="POST" action="{{ route('account.updateUsername') }}">
                                    @csrf
                                    <label class="pf-label" for="pf-username">Username</label>
                                    <input id="pf-username" type="text" name="username" value="{{ $user->username }}" required>
                                    <div class="pf-row__actions">
                                        <button type="button" class="pf-btn pf-btn--ghost" onclick="pfCancel('username')">Cancel</button>
                                        <button type="submit" class="pf-btn pf-btn--solid">Save</button>
                                    </div>
                                </form>
                            </div>

                            {{-- Email --}}
                            <div class="pf-row" data-row="email">
                                <div class="pf-row__view">
                                    <div><span class="pf-label">Email</span><span class="pf-value">{{ $user->email }}</span></div>
                                    <button type="button" class="pf-btn pf-btn--ghost" onclick="pfEdit('email')"><i class="fa-solid fa-pen"></i> Edit</button>
                                </div>
                                <form class="pf-row__edit" method="POST" action="{{ route('account.updateEmail') }}">
                                    @csrf
                                    <label class="pf-label" for="pf-email">Email</label>
                                    <input id="pf-email" type="email" name="email" value="{{ $user->email }}" required>
                                    <div class="pf-row__actions">
                                        <button type="button" class="pf-btn pf-btn--ghost" onclick="pfCancel('email')">Cancel</button>
                                        <button type="submit" class="pf-btn pf-btn--solid">Save</button>
                                    </div>
                                </form>
                            </div>

                            {{-- Password --}}
                            <div class="pf-row" data-row="password">
                                <div class="pf-row__view">
                                    <div><span class="pf-label">Password</span><span class="pf-value">••••••••</span></div>
                                    <button type="button" class="pf-btn pf-btn--ghost" onclick="pfEdit('password')"><i class="fa-solid fa-pen"></i> Change</button>
                                </div>
                                <form class="pf-row__edit" method="POST" action="{{ route('account.updatePassword') }}">
                                    @csrf
                                    <span class="pf-label">Change password</span>
                                    <input type="password" name="current_password" placeholder="Current password" autocomplete="current-password" required>
                                    <div class="pf-two">
                                        <input type="password" name="new_password" placeholder="New password" autocomplete="new-password" required>
                                        <input type="password" name="new_password_confirmation" placeholder="Confirm new password" autocomplete="new-password" required>
                                    </div>
                                    <div class="pf-row__actions">
                                        <button type="button" class="pf-btn pf-btn--ghost" onclick="pfCancel('password')">Cancel</button>
                                        <button type="submit" class="pf-btn pf-btn--solid">Update password</button>
                                    </div>
                                </form>
                            </div>

                            {{-- Theme --}}
                            <div class="pf-row">
                                <div class="pf-row__view">
                                    <div><span class="pf-label">Theme</span><span class="pf-value">Colors used across NoveLite</span></div>
                                </div>
                                <form method="POST" action="{{ route('theme.change') }}" class="pf-themes">
                                    @csrf
                                    @foreach (['default' => ['Default', '#412234', '#EAD7D7'], 'calm' => ['Calm', '#006D77', '#D7E5E4'], 'cozy' => ['Cozy', '#A35D25', '#EADFCC']] as $key => [$name, $c1, $c2])
                                        <label class="pf-theme">
                                            <input type="radio" name="theme" value="{{ $key }}" @checked($theme === $key) onchange="this.form.submit()">
                                            <span class="pf-theme__swatch" style="--c1: {{ $c1 }}; --c2: {{ $c2 }}"></span>
                                            <span>{{ $name }}</span>
                                        </label>
                                    @endforeach
                                </form>
                            </div>
                        </div>

                        {{-- Danger zone --}}
                        <div class="pf-danger">
                            <div>
                                <strong>Delete account</strong>
                                <p>Removes your profile, reviews, borrowed books and read list. This can't be undone.</p>
                            </div>
                            <form method="POST" action="{{ route('account.delete') }}"
                                onsubmit="return confirm('Delete your NoveLite account? This removes your reviews, borrowed books and read list, and can\'t be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pf-btn pf-btn--danger"><i class="fa-regular fa-trash-can"></i> Delete account</button>
                            </form>
                        </div>
                    </section>
                    @endif
                </div>
            </div>

            {{-- Profile picture dialog --}}
            <div class="pf-modal" id="pf-photo" role="dialog" aria-modal="true" aria-labelledby="pf-photo-title" hidden>
                <div class="pf-modal__card">
                    <button type="button" class="pf-modal__close" onclick="pfClose('pf-photo')" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                    <h3 id="pf-photo-title">Profile picture</h3>
                    <form method="POST" action="{{ route('account.updateProfilePicture') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="pf-drop">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span><strong>Upload an image</strong><br><small>JPG or PNG, up to 2 MB</small></span>
                            <input type="file" name="profile_picture_upload" accept="image/*" onchange="this.closest('.pf-drop').querySelector('small').textContent = this.files[0]?.name || ''">
                        </label>
                        <div class="pf-or"><span>or</span></div>
                        <input type="url" name="profile_picture_url" placeholder="Paste an image link">
                        <div class="pf-row__actions">
                            <button type="button" class="pf-btn pf-btn--ghost" onclick="pfClose('pf-photo')">Cancel</button>
                            <button type="submit" class="pf-btn pf-btn--solid">Save picture</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <script>
            function pfEdit(row) {
                document.querySelectorAll('.pf-row.is-editing').forEach((r) => r.classList.remove('is-editing'));
                const el = document.querySelector(`.pf-row[data-row="${row}"]`);
                el.classList.add('is-editing');
                el.querySelector('.pf-row__edit input')?.focus();
            }
            function pfCancel(row) {
                document.querySelector(`.pf-row[data-row="${row}"]`).classList.remove('is-editing');
            }
            function pfOpen(id) { document.getElementById(id).hidden = false; }
            function pfClose(id) { document.getElementById(id).hidden = true; }
            document.getElementById('pf-photo').addEventListener('click', (e) => {
                if (e.target.id === 'pf-photo') pfClose('pf-photo');
            });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') pfClose('pf-photo'); });
        </script>
    @endsection
</body>

</html>
