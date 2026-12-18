<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="/css/contact.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>Contact Us | NoveLite</title>

</head>
<body>
    @extends('layouts.layout')

    @section('content')
        <main class="contact-us-page">
            <div class="container">
                <nav aria-label="Breadcrumb" class="breadcrumbs">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <span>/</span>
                        <li aria-current="page">Contact Us</li>
                    </ol>
                </nav>

                <div class="main_section">
                    <div class="header">
                        <h1>Connect with Novelite!</h1>
                        <p>We're here to listen and provide the support you need. Reach out to us through any of the following ways!</p>
                    </div>

                    <div class="contact-section">
                        <!-- Slider main container -->
                        <div class="swiper contact-swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                <div class="swiper-slide">
                                    <div class="contact-method">
                                        <h2>Email us</h2>
                                        <p>For inquiries, feedback, or just to say hello, our inbox is always open for you.</p>
                                        <button id="email_button" class="btn" onclick="window.location.href='mailto:info@NoveLite.com'">info@NoveLite.com</button>
                                    </div>
                                </div>
                                
                                <div class="swiper-slide">
                                    <div class="contact-method">
                                        <h2>Call us Anytime!</h2>
                                        <p>Questions or concerns? Our dedicated support team is available 24/7.</p>
                                        <button id="phone_button" class="btn" onclick="window.location.href='tel:{{ config('app.contact_phone') }}'">+639*********</button>
                                    </div>
                                </div>
                                
                                <div class="swiper-slide">
                                    <div class="contact-method">
                                        <h2>Stay In The Loop</h2>
                                        <p>Follow us on social media for updates, news, and community engagement.</p>
                                        <button id="facebook" class="soc-btn" onclick="window.location.href='https://www.facebook.com/NoveLite'">Facebook</button>
                                        <button id="instagram" class="soc-btn" onclick="window.location.href='https://www.instagram.com/NoveLite'">Instagram</button>
                                    </div>
                                </div>
                            </div>
                            <!-- If we need pagination -->
                            <div class="swiper-pagination"></div>
                            
                            <!-- If we need navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>

                    <div class="help-section">
                        <div class="help-section-header">
                            <h2>We're here to help!</h2>
                            <p>Have questions, need support, or just want to share some feedback? We value your input and are here to assist you. Reach out to us, and we'll get back to you promptly.</p>
                        </div>

                        <form id="contactForm">
                            <div class="form-group">
                                <label for="name">Your Name</label>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="your@email.com" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" placeholder="Regarding my order" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" placeholder="How can we help you?" required></textarea>
                            </div>
                            <button type="submit" class="send-btn">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    @endsection

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const contactSwiper = new Swiper('.contact-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30
                }
            },
            a11y: {
                prevSlideMessage: 'Previous contact method',
                nextSlideMessage: 'Next contact method',
            }
        });
    });
    </script>
</body>
</html>