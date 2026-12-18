<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link href="/css/home.css" rel="stylesheet">
    <link href="/css/collection_subjects.css" rel="stylesheet">
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{ route('home') }}">Home</a>
                    <span> / </span>
                    <a><b>Collection Subjects</b></a>
                </div>
                <div class="main_section">
                    <div class="collection_header">
                        <h1>Collection Subjects </h1>
                        <div class="searchBar">
                            <button class="menu"><i class="fa-solid fa-bars"></i></button>
                            <form action="{{ route('advancedSearch') }}" method="GET">
                                <input type="text" placeholder="Search by Book Title" name="q"
                                    value="{{ $searchTerm ?? '' }}">
                                    
                                <button type="submit" class="search"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>
                    </div>
                    <section class="collection_subjects">
                        <!-- FIRST COLUMN SUBJECTS -->
                        <div class="first_column">
                            <div class="list-content">
                                <h2>Arts</h2>
                                <ul>
                                    <li><a href="{{ route('collection.show', ['slug' => 'architecture']) }}">Architecture</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'art-instruction']) }}">Art Instruction</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'art-history']) }}">Art History</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'dance']) }}">Dance</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'design']) }}">Design</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'fashion']) }}">Fashion</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'film']) }}">Film</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'graphic-design']) }}">Graphic Design</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'music']) }}">Music</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'music-theory']) }}">Music Theory</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'painting']) }}">Painting</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'photography']) }}">Photography</a></li>
                                </ul>
                            </div>
                            <div class="list-content">
                                <h2>Fiction</h2>
                                <ul>
                                    <li><a href="{{ route('collection.show', ['slug' => 'fantasy']) }}">Fantasy</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'historical-fiction']) }}">Historical Fiction</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'horror']) }}">Horror</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'humor']) }}">Humor</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'magic']) }}">Magic</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'mystery']) }}">Mystery</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'plays']) }}">Plays</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'poetry']) }}">Poetry</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'romance']) }}">Romance</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'science-fiction']) }}">Science Fiction</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'short-stories']) }}">Short Stories</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'thriller']) }}">Thriller</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'young-adult']) }}">Young Adult</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- SECOND COLUMN SUBJECTS -->
                        <div class="second_column">
                            <div class="list-content">
                                <h2>Science & Mathematics</h2>
                                <ul>
                                    <li><a href="{{ route('collection.show', ['slug' => 'anthropology']) }}">Anthropology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'astronomy']) }}">Astronomy</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'biology']) }}">Biology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'biochemistry']) }}">Biochemistry</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'botany']) }}">Botany</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'chemistry']) }}">Chemistry</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'computer-science']) }}">Computer Science</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'earth-science']) }}">Earth Science</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'ecology']) }}">Ecology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'environmental-science']) }}">Environmental Science</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'geology']) }}">Geology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'genetics']) }}">Genetics</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'meteorology']) }}">Meteorology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'physics']) }}">Physics</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'psychology']) }}">Psychology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'medicine']) }}">Medicine</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'microbiology']) }}">Microbiology</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'mathematics']) }}">Mathematics</a></li>
                                </ul>
                            </div>
                            <div class="list-content">
                                <h2>Business &amp; Finance</h2>
                                <ul>
                                    <li><a href="{{ route('collection.show', ['slug' => 'management']) }}">Management</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'entrepreneurship']) }}">Entrepreneurship</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'business-economics']) }}">Business Economics</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'business-success']) }}">Business Success</a></li>
                                    <li><a href="{{ route('collection.show', ['slug' => 'finance']) }}">Finance</a></li>
                                </ul>
                            </div>
                            </div>
                            <div class="third_column">
                                <div class="list-content">
                                    <h2>History</h2>
                                    <ul>
                                        <li><a href="{{ route('collection.show', ['slug' => 'ancient-civilization']) }}">Ancient Civilization</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'archaeology']) }}">Archaeology</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'anthropology']) }}">Anthropology</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'world-history']) }}">World History</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'social-life-and-customs']) }}">Social Life and Customs</a></li>
                                    </ul>
                                </div>
                                <div class="list-content">
                                    <h2>Health &amp; Wellness</h2>
                                    <ul>
                                        <li><a href="{{ route('collection.show', ['slug' => 'cooking']) }}">Cooking</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'mental-health']) }}">Mental Health</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'exercise']) }}">Exercise</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'nutrition']) }}">Nutrition</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'self-help']) }}">Self-Help</a></li>
                                    </ul>
                                </div>
                                <div class="list-content">
                                    <h2>Biography</h2>
                                    <ul>
                                        <li><a href="{{ route('collection.show', ['slug' => 'autobiographies']) }}">Autobiographies</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'history-politics-and-government']) }}">History Politics and <br>Government</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'world-war-2']) }}">World War 2</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'kings-and-rulers']) }}">Kings and Rulers</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'composers']) }}">Composers</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'artists']) }}">Artists</a></li>
                                    </ul>
                                </div>
                                <div class="list-content">
                                    <h2>Children's Books</h2>
                                    <ul>
                                        <li><a href="{{ route('collection.show', ['slug' => 'kids-book']) }}">Kids Book</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'stories-in-rhyme']) }}">Stories in Rhyme</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'baby-books']) }}">Baby Books</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'bedtime-books']) }}">Bedtime Books</a></li>
                                        <li><a href="{{ route('collection.show', ['slug' => 'picture-books']) }}">Picture Books</a></li>
                                    </ul>
                                </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    @endsection
</body>

</html>
