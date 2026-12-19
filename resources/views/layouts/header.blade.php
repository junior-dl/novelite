<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Navbar</title>

    <link href="/css/header.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/header.css')) }}" rel="stylesheet">
    <link href="/css/fonts.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/fonts.css')) }}" rel="stylesheet">
    <link href="/css/main.css?v={{ env('VERCEL_GIT_COMMIT_SHA') ? substr(env('VERCEL_GIT_COMMIT_SHA'), 0, 8) : filemtime(public_path('css/main.css')) }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
    </style>
</head>
<body>

    <header>
        <div class="container">
            <ul class="sidebar">
                <li onclick="hideSidebar()">
                    <a href="#" onclick="event.preventDefault();">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#ead7d7"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg>
                    </a>
                </li>

                <li><a href="{{route('home')}}">Home</a></li>

                
                <li class="dropdown_container">
                    <p onclick="toggleDropdown(this)">Browse Books&nbsp;{{-- - --}}&nbsp;<i class="fa-solid fa-caret-right"></i></p>
                
                    <!-- Browse Books Dropdown -->
                    <div class="bb_dropdown">
                        <ul>
                            <li><a href="{{route('collection')}}">Collection Subjects</a></li>
                            <li><a href="{{route('advancedSearch')}}">Advanced Search</a></li>
                        </ul>
                    </div>
                </li>

                <li><a href="{{route('trending_books')}}">Popular/Trending Books</a></li>
                <li><a href="{{route('request_book')}}">Request a Book</a></li>

                <!-- REMOVE DROPDOWNS FROM SIDEBAR? DUE TO FOOTER?
                <li class="dropdown_container">
                    <p onclick="toggleDropdown(this)">About&nbsp;{{-- - --}}&nbsp;<i class="fa-solid fa-caret-right"></i></p>

                   
                    <div class="bb_dropdown">
                        <ul>
                            <li><a href="{{route('contact')}}">Contact</a></li>
                            <li><a href="{{route('aboutUs')}}">About Us</a></li>
                        </ul>
                    </div>
                </li>
                <li class="dropdown_container">
                    <p onclick="toggleDropdown(this)">Help&nbsp;{{-- - --}}&nbsp;<i class="fa-solid fa-caret-right"></i></p>

                
                    <div class="bb_dropdown">
                        <ul>
                            <li><a href="">FAQs</a></li>
                            <li><a href="">Site Map</a></li>
                        </ul>
                    </div>
                </li> -->

                @if(Auth::check())
                    <li><button onclick="window.location.href='{{route('accountPage')}}'">Profile</button></li>
                    
                    <li>
                        <form id ="logout" method="POST" action ="{{ route('logout') }}">
                        @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                @else
                    <li><button onclick="window.location.href='{{route('login')}}'">Log In</button></li>
                    <li><button onclick="window.location.href='{{route('signup')}}'">Create an Account</button></li>
                @endif
            </ul>

            <ul class="larger-screen">
                <li>
                    <a href="{{route('home')}}">
                        <div class="full-logo">
                            <img src="/assets/logo.svg" alt="Logo" class="logo">
                            <h1 class="title">NoveLite</h1>
                        </div>
                    </a>
                </li>

                <div class="center-items">
                    <!-- BROWSE BOOKS Container -->
                    <li class="hideOnMobile {{ request()->routeIs('home') ? 'is-active' : '' }}"><a href="{{route('home')}}">Home</a></li>
                    <li class="hideOnMobile {{ request()->routeIs('collection*', 'advancedSearch', 'bookPage') ? 'is-active' : '' }}">
                        <p>Browse Books&nbsp;{{-- - --}}&nbsp;<i class="fa-solid fa-caret-down"></i></p>
                        {{-- drop down --}}
                        <div class="bb_dropdown">
                            <ul>
                                <li><a href="{{route('collection')}}">Collection Subjects</a></li>
                                <li><a href="{{route('advancedSearch')}}">Advanced Search</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="hideOnMobile {{ request()->routeIs('trending_books') ? 'is-active' : '' }}"><a href="{{route('trending_books')}}">Popular/Trending Books</a></li>
                    <li class="hideOnMobile {{ request()->routeIs('request_book') ? 'is-active' : '' }}"><a href="{{route('request_book')}}">Request a Book</a></li>

                </div>

                <div class="right-items">
                    @if(Auth::check())
                        <li class="hideOnMobile"><button onclick="window.location.href='{{route('accountPage')}}'">Profile</button></li>
                        
                        <!--The form is for the Logout as it generally good security practice to maintain routing for logout through POST -->
                        <form method="POST" action = "{{ route('logout') }}" >
                            @csrf
                            <li class="hideOnMobile"><button type="submit">Logout</button></li>
                        </form>
                    @else
                        <li class="hideOnMobile"><button class="btn-ghost" onclick="window.location.href='{{route('login')}}'">Log In</button></li>
                        <li class="hideOnMobile"><button class="btn-solid" onclick="window.location.href='{{route('signup')}}'">Create an Account</button></li>
                    @endif
                </div>

                <li class="menu-button" onclick="showSidebar()">
                    <a href="#" onclick="event.preventDefault();">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#ead7d7"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg>
                    </a>
                </li>
            </ul>
        </div>
    </header>

    <script>
        // Hide the header while scrolling down, show it again on scroll up
        (function () {
            const header = document.querySelector('header');
            if (!header) return;
            let lastY = window.scrollY;
            let ticking = false;
            const setH = () => document.body.style.setProperty('--nl-header-h', header.offsetHeight + 'px');
            setH();
            window.addEventListener('resize', setH);

            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => {
                    const y = window.scrollY;
                    const sidebarOpen = document.querySelector('.sidebar')?.style.display === 'flex';
                    if (y > lastY && y > header.offsetHeight && !sidebarOpen) {
                        header.classList.add('header--hidden');
                        document.body.classList.add('header-is-hidden');
                    } else if (y < lastY - 4 || y <= header.offsetHeight) {
                        header.classList.remove('header--hidden');
                        document.body.classList.remove('header-is-hidden');
                    }
                    lastY = y;
                    ticking = false;
                });
            }, { passive: true });
        })();

        function showSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.style.display = 'flex';
            }
        }

        function hideSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.style.display = 'none';
            }
        }

        function toggleDropdown(element) {
            const dropdown = element.nextElementSibling; // Get the next sibling element, which is the dropdown
            const icon = element.querySelector('i'); // Get the icon within the <p> element

            if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                dropdown.style.display = 'block'; // Show the dropdown
                icon.classList.remove('fa-caret-right');
                icon.classList.add('fa-caret-down'); // Change icon to caret-down
            } else {
                dropdown.style.display = 'none'; // Hide the dropdown
                icon.classList.remove('fa-caret-down');
                icon.classList.add('fa-caret-right'); // Change icon to caret-right
            }
        }
    </script>

</body>
</html>