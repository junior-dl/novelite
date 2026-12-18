<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoveLite</title>

    <link href="/css/request_book.css" rel="stylesheet" />
</head>

<body>
    @extends('layouts.layout')

    @section('content')
        <main>
            <div class="request_container">
                <div class="request_section">
                    <div class="left_side">
                        <h1>Help Us Expand Our Collection</h1>
                        <div class="subtext">
                            <p>At Novel Library, we're always open to your suggestions and feedback.</p>
                            <br />

                            <p>Let us know what you'd love to read — your favorite book might be our next addition!</p>
                        </div>
                    </div>
                    <div class="right_side">
                            <h1>📚 Request a Book</h1>
    
                            <form method="POST" action="{{ route('book.request') }}">
                                @csrf
                                <label>Book Title/Name <span style="color:red;">*</span></label>
                                <input type="text" name="title" placeholder="Book Title/Name" required />

                                <label>Book Author <span style="color:red;">*</span></label>
                                <input type="text" name="author" placeholder="Book Author" required />

                                <label>Book Genre <span style="color:red;">*</span></label>
                                <input type="text" name="genre" placeholder="Book Genre" required/>

                                <label>Email Address <span style="color:red;">*</span></label>
                                <input type="email" name="email" placeholder="Your Email Address" required />

                                <label>Additional Info </label>
                                <textarea name="info" placeholder="Additional Info" rows="4"></textarea>

                                <button type="submit">Submit Request</button>
                            </form>
                    </div>

                    <!--Thank you modal after successful request -->
                    @if (session('success'))
                    <div id="successModal" class="modal-overlay">
                        <div class="modal-box">
                            <h2>Thank You!</h2>
                            <p>{{session('success')}}</p>
                            <button onclick="closeModal()">Close</button>
                        </div>
                    </div>

                    <script>
                        function closeModal(){
                            document.getElementById('successModal').style.display = 'none';
                        }

                        //Auto close the modal after 5 seconds
                        setTimeout(closeModal, 5000);
                    </script>
                    @endif

                </div>
            </div>
        </main>
    @endsection
</body>

</html>
