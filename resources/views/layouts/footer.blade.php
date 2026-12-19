<html>
<head>
        
    <link href="/css/footer.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/footer.css')) }}" rel="stylesheet">
    <link href="/css/fonts.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/fonts.css')) }}" rel="stylesheet">
    <link href="/css/main.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/main.css')) }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <footer>
        <div class="container">
            <div class="logo_container">
                <img src="/assets/logo2.svg" alt="Logo" class="logo">
                <p class="footer-tagline">Discover classic books, borrow the free ones, and share what you thought of them.</p>
            </div>
            <div class="footer_third">
                <h1>Discover</h1>
                <a href="{{route('home')}}">Home</a>
                <a href="{{route('collection')}}">Collection Subjects</a>
                <a href="{{route('advancedSearch')}}">Advanced Search</a>
            </div>
            <div class="footer_third">
                <h1>About</h1>
                <a href="{{route('contact')}}">Contact</a>
                <a href="{{route('aboutUs')}}">About Us</a>
            </div>
            <div class="footer_third">
                <h1>Help</h1>
                <a href="{{route('faq')}}">FAQs</a>
                <a href="{{route('request_book')}}">Request a Book</a>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom__inner">
                <span>&copy; {{ date('Y') }} NoveLite</span>
                <span>Free ebooks from <a href="https://www.gutenberg.org" target="_blank" rel="noopener">Project Gutenberg</a> and the <a href="https://archive.org" target="_blank" rel="noopener">Internet Archive</a></span>
            </div>
        </div>
    </footer>
    <link href="/css/responsive.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/responsive.css')) }}" rel="stylesheet">
</body>
</html>