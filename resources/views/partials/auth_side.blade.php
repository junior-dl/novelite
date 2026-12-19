{{-- Left panel shared by login & signup --}}
<div class="auth-side">
    <div class="auth-side__covers" aria-hidden="true">
        @foreach ($covers ?? [] as $i => $cover)
            <img src="{{ $cover->cover_file_path }}" alt="" class="auth-cover auth-cover--{{ $i + 1 }}">
        @endforeach
    </div>
    <h1>{{ $heading }}</h1>
    <p class="auth-side__lead">{{ $lead }}</p>
    <ul class="auth-perks">
        <li><i class="fa-solid fa-book-open"></i> Borrow and download free public-domain classics</li>
        <li><i class="fa-solid fa-heart"></i> Keep a read list of books you want next</li>
        <li><i class="fa-solid fa-star"></i> Rate and review what you've read</li>
    </ul>
</div>
