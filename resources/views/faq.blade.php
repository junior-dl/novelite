<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="/css/faq.css" rel="stylesheet">

</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="container">
                <div class="breadcrumbs">
                    <a href="{{route('home') }}">Home</a>
                    <span> / </span>
                    <a><b>Frequently Asked Questions </b></a>
                </div>
                <div class="faq_section">
                    <div class="page_header">
                        <h1>Frequently Asked Questions</h1>
                    </div>
                    <div class="faq_content">
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>How do I register/create a NoveLite Account?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                <p>Click the Create an Account button located at top right side of the screen.  It will 
                                    provide you a form to answer needed for you to be able to create an account.
                                </p>
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>How do I login to my NoveLite Account?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                Remember to click the Login button located at top right side of the website.
                                There is a form that you will need to fill up with the proper credentials of your account, after which
                                you should be able to access your NoveLite Account.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>How do I reset my password?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                Go to your account in your My Login page after you have logged in, and click the reset my password
                                button. It will provide you the necessary steps for us to verify you in order to proceed with the 
                                password reset.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Do I need to create an account to access the resources in NoveLite?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                Yes! It is required to create an account before you are given access to the resources offered by our
                                services.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Are all the books in NoveLite completely free?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                Yes, it is completely free! The NoveLite Team aims to provide inclusive and convenient access
                                to all users of our services, as we believe that access to both academic and literary
                                resources is an important right for everyone.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Can I download books or only read them online?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                NoveLite allows our users to download books from our services. As of the moment, we are in the grounds for 
                                implementing services that allows our users to read our books online in the future.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>How do I save or bookmark a book for later?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                NoveLite allows you to save and bookmark books for your own benefit. There will be a button beside
                                every book that allows you to save that book in your wishlist which you can then access later.
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Which file formats are available (PDF, EPUB, MOBI)?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                NoveLite allows our users to download and borrow books with ePub formats. As of the moment, the integration of 
                                other file formats such as PDF, MOBI are still under discussion. 
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Can I delete my account?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                NoveLite users are free to delete their account at any time. The delete account button is located at 
                                their Account Page where you will see a button "Delete Account". It will ask for your credentials to verify
                                the deletion process
                            </div>
                        </div>
                        <div class="faq_item">
                            <div class="faq_question" onclick="toggleFaq(this)">
                                <h3>Can I request a specific book to be added?</h3>
                                <i class="fas fa-chevron-down faq-icon"></i>
                            </div>
                            <div class="faq_answer">
                                Yes, Novelite allows our users to suggest books to be added into our Novel Library. You can request
                                a certain book you would like us to integrate through the Request a Book page. You may access the page
                                through the navigation located at the top-most part of your screen.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    @endsection

    <script>
    function toggleFaq(element) {
        const answer = element.nextElementSibling;
        const icon = element.querySelector('.faq-icon');

        const isActive = answer.classList.contains("active");

        answer.classList.toggle("active", !isActive);
        icon.classList.toggle("rotated", !isActive);
    }
</script>

</body>

</html>
