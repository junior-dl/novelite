<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs | NoveLite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="/css/pages_refresh.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/pages_refresh.css')) }}" rel="stylesheet">
</head>
<body>
    @extends('layouts.layout')
    @section('content')
        @php
            $faqs = [
                'Your account' => [
                    ['How do I create an account?', 'Click <strong>Create an Account</strong> at the top right, then choose a username, enter your email and pick a password (6+ characters).'],
                    ['How do I log in?', 'Click <strong>Log In</strong> at the top right and enter your email and password. Tick <em>Keep me logged in</em> to stay signed in on that device.'],
                    ['How do I change my password, email or username?', 'Open your <strong>Profile</strong> (top right) and scroll to <em>Account settings</em>. Each row has an Edit button. Changing your password asks for your current one first.'],
                    ['Can I delete my account?', 'Yes. In your <strong>Profile</strong>, scroll to the bottom and use <em>Delete account</em>. You\'ll be asked to confirm, because it permanently removes your reviews, borrowed books and read list.'],
                ],
                'Books & reading' => [
                    ['Are the books really free?', 'Yes. Every book you can borrow is in the public domain, with free files from <a href="https://www.gutenberg.org" target="_blank" rel="noopener">Project Gutenberg</a> or the Internet Archive. A few listed books are still under copyright. They show <em>Not available to borrow</em>, but you can still save and review them.'],
                    ['Do I need an account to read?', 'You can browse, search and read descriptions without one. To <strong>borrow and download</strong> a book, save it to your read list, or leave a review, you\'ll need a free account.'],
                    ['How do I download a book?', 'Open a book and press <strong>Borrow</strong>. The button turns into <strong>Download</strong> and the book is saved under <em>Borrowed books</em> in your Profile.'],
                    ['Which file formats are available?', 'Most downloads are <strong>EPUB</strong>, which works in Apple Books, Google Play Books, most e-readers and free apps like Calibre. A few are PDF. The book page shows which one you\'ll get.'],
                    ['How do I save a book for later?', 'Press <strong>Add to read list</strong> on any book page. You\'ll find it under <em>To read</em> in your Profile.'],
                    ['Can I request a book that isn\'t here?', 'Yes. Use <a href="' . route('request_book') . '">Request a Book</a>. We add public-domain titles, so very recent books usually aren\'t possible.'],
                ],
            ];
        @endphp
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <span class="breadcrumb-current">FAQs</span>
                </div>

                <div class="main_section pg">
                    <div class="pg-head">
                        <h1>Frequently asked questions</h1>
                        <p>Quick answers about accounts, borrowing and downloads.</p>
                    </div>

                    <div class="fq-layout">
                        <div class="fq-groups">
                            @foreach ($faqs as $group => $items)
                                <section class="fq-group">
                                    <h2>{{ $group }}</h2>
                                    @foreach ($items as [$q, $a])
                                        <details class="fq-item" @if ($loop->parent->first && $loop->first) open @endif>
                                            <summary>{{ $q }} <i class="fa-solid fa-chevron-down"></i></summary>
                                            <div class="fq-answer"><p>{!! $a !!}</p></div>
                                        </details>
                                    @endforeach
                                </section>
                            @endforeach
                        </div>

                        <aside class="fq-help">
                            <span class="pg-route__icon"><i class="fa-solid fa-life-ring"></i></span>
                            <h3>Still stuck?</h3>
                            <p>Send us a message and we'll get back to you.</p>
                            <a href="{{ route('contact') }}#message" class="pg-btn pg-btn--solid">Contact us</a>
                        </aside>
                    </div>
                </div>
            </div>
        </main>
    @endsection
</body>
</html>
