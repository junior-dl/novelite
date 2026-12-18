<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Learn about NoveLite - our mission, community, and the team behind our platform">
    <link rel="stylesheet" href="/css/aboutUs.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>About Us | NoveLite</title>
</head>
<body>
    @extends('layouts.layout')

    @section('content')
        <main class="about-page">
            <div class="container">
                <div class="breadcrumbs">
                        <a href="{{route ('home') }}">Home</a>
                        <span>/</span>
                        <a><b>About Us</b></a>
                </div>

                <section class="about-section" aria-labelledby="about-heading">
                    <h1 id="about-heading">About NoveLite</h1>
                    <div class="about-content">
                        <p>Welcome to NoveLite, your premier destination for discovering and enjoying a vast collection of novels. Founded in 2025, we're dedicated to connecting readers with stories that inspire, entertain, and transform.</p>
                        
                        <p>Our platform was born from a shared passion for literature and technology. We believe that everyone deserves access to great stories, regardless of their location or budget. That's why we've built a community-driven platform that supports both established authors and emerging voices.</p>
                        
                        <p>At NoveLite, we're more than just a reading platform - we're a community of book lovers committed to fostering literary appreciation and supporting creative talent worldwide.</p>
                    </div>
                </section>

                <section class="mission-community" aria-labelledby="mission-heading">
                    <div class="box mission">
                        <div class="text-content">
                            <h2 id="mission-heading">Our Mission</h2>
                            <p>To democratize access to literature by providing an affordable, accessible platform that connects readers with quality content while supporting authors at all stages of their careers.</p>
                            <ul class="mission-values">
                                <li>Promote literacy and reading culture</li>
                                <li>Support diverse voices in literature</li>
                                <li>Innovate the digital reading experience</li>
                                <li>Build a sustainable ecosystem for creators</li>
                            </ul>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('images/mission-image.jpg') }}" alt="Team collaborating in office" loading="lazy">
                        </div>
                    </div>
                    
                    <div class="box community">
                        <div class="text-content">
                            <h2>NoveLite Community</h2>
                            <p>Join over 500,000 readers and 10,000 authors in our growing community. Participate in reading challenges, author Q&As, and book discussions.</p>
                            <div class="community-stats">
                                <div class="stat">
                                    <span class="number">500K+</span>
                                    <span class="label">Active Readers</span>
                                </div>
                                <div class="stat">
                                    <span class="number">10K+</span>
                                    <span class="label">Published Authors</span>
                                </div>
                                <div class="stat">
                                    <span class="number">1M+</span>
                                    <span class="label">Books Read</span>
                                </div>
                            </div>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('images/community-image.jpg') }}" alt="Community members discussing books" loading="lazy">
                        </div>
                    </div>
                </section>
               
                <section class="team-section" aria-labelledby="team-heading">
                    <h2 id="team-heading">Meet Our Team</h2>
                    <p class="team-subheading">The passionate individuals behind NoveLite</p>
                    
                    <div class="swiper team-swiper">
                        <div class="swiper-wrapper">
                            <!-- Team Member 1 -->
                            <div class="swiper-slide">
                                <article class="team-member">
                                    <div class="member-image">
                                        <img src="{{ asset('assets/profile1.jpg') }}" alt="Portrait of Jon Patric Garganian" loading="lazy">
                                    </div>
                                    <div class="member-info">
                                        <h3 class="name">Jon Patric Garganian</h3>
                                        <p class="position">Founder & CEO</p>
                                        <p class="bio">With 15 years in publishing and tech, Jon Patric envisioned a platform that bridges authors and readers globally.</p>
                                        <div class="social-links">
                                            <a href="#" aria-label="John's LinkedIn profile"><i class="fab fa-linkedin"></i></a>
                                            <a href="#" aria-label="John's Twitter profile"><i class="fab fa-twitter"></i></a>
                                        </div>
                                    </div>
                                </article>
                            </div>

                            <!-- Team Member 2 -->
                            <div class="swiper-slide">
                                <article class="team-member">
                                    <div class="member-image">
                                        <img src="{{ asset('assets/profile2.jpg') }}" alt="Portrait of Justine Limguis" loading="lazy">
                                    </div>
                                    <div class="member-info">
                                        <h3 class="name">Justine Limguis</h3>
                                        <p class="position">CTO</p>
                                        <p class="bio">Tech visionary with expertise in building scalable platforms that enhance user experiences.</p>
                                        <div class="social-links">
                                            <a href="#" aria-label="Jane's GitHub profile"><i class="fab fa-github"></i></a>
                                            <a href="#" aria-label="Jane's Twitter profile"><i class="fab fa-twitter"></i></a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            
                            <!-- Team Member 3 -->
                            <div class="swiper-slide">
                                <article class="team-member">
                                    <div class="member-image">
                                        <img src="{{ asset('assets/profile3.jpg') }}" alt="Portrait of Drahcir Riegnier Santos" loading="lazy">
                                    </div>
                                    <div class="member-info">
                                        <h3 class="name">Drahcir Riegnier Santos</h3>
                                        <p class="position">Head of Content</p>
                                        <p class="bio">Former editor with a sharp eye for compelling narratives and a strong passion for discovering and nurturing talented authors.</p>
                                        <div class="social-links">
                                            <a href="#" aria-label="Alex's LinkedIn profile"><i class="fab fa-linkedin"></i></a>
                                            <a href="#" aria-label="Alex's Instagram profile"><i class="fab fa-instagram"></i></a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>

                        <!-- Navigation and Pagination -->
                        <div class="swiper-button-prev" aria-label="Previous team member"></div>
                        <div class="swiper-button-next" aria-label="Next team member"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </section>
            </div>
        </main>
    @endsection

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const teamSwiper = new Swiper('.team-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                }
            },
            a11y: {
                prevSlideMessage: 'Previous team member',
                nextSlideMessage: 'Next team member',
            }
        });
    });
    </script>
</body>
</html>