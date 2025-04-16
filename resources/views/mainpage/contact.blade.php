@extends('components.layoutmain')

@section('title', 'Contact | Event Management System')

@section('content')

    @vite(['resources/css/main_css/contact_styles.css', 'resources/js/app.js'])

    <h1 class="contact-title">Get In Touch</h1>

    <!-- Normal contact part -->
    <div class="container-contact">
        <div class="contact-container">
            <div class="contact-section">

                <!-- Phone contact section -->
                <div class="contact-phone">
                    <img src="{{ asset('images_contact/phoneicon.png') }}" alt="Phone Icon">
                    <h2>Customer support:</h2>
                    <p>+1 (123) 456-7890</p>
                    <br>
                    <h2>Sales Inquiries:</h2>
                    <p>+1 (234) 567-8901</p>
                    <br>
                    <h2>Technical Support:</h2>
                    <p>+1 (345) 678-9012</p>
                </div>

                <!-- address contact section -->
                <div class="contact-address">
                    <img src="{{ asset('images_contact/addressicon.png') }}" alt="Address Icon">
                    <h2>Our Main Office:</h2>
                    <p>[Your Company Name]<br>
                        123 Business Street, Suite 456
                        City, State, ZIP Code
                        Country</p>
                        <br>
                    <h2>Our Second Office:</h2>
                    <p>[Your Company Name]<br>
                        123 Business Street, Suite 456
                        City, State, ZIP Code
                        Country</p>
                </div>

                <!-- email contact section -->
                <div class="contact-email">
                    <img src="{{ asset('images_contact/emailicon.png') }}" alt="Email Icon">
                    <h2>General Business:</h2>
                    <p>General Inquiries – info@yourcompany.com</p>
                    <br>
                    <h2>Customer Support:</h2>
                    <p>Support Team – support@yourcompany.com</p>
                    <br>
                    <h2>Human Resources (HR):</h2>
                    <p>Careers & Hiring – hr@yourcompany.com</p>
                    <p>Job Applications – careers@yourcompany.com</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Social media part -->
    <div class="container-socmed">
        <div class="socmed-container">
            <div class="card-instagram">
                <img src="{{ asset('images_contact/instagram.png') }}" alt="Instagram Icon">
                <button class="ig-button"><a href="https://www.instagram.com/" target="_blank">Visit Us</a></button>
            </div>

            <div class="card-facebook">
                <img src="{{ asset('images_contact/facebook.png') }}" alt="Facebook Icon">
                <button class="fb-button"><a href="https://www.facebook.com/" target="_blank">Visit Us</a></button>
            </div>

            <div class="card-twitter">
                <img src="{{ asset('images_contact/twitter.png') }}" alt="Twitter Icon">
                <button class="twit-button"><a href="https://x.com/?lang=en-my" target="_blank">Visit Us</a></button>
            </div>

            <div class="card-tiktok">
                <img src="{{ asset('images_contact/tiktok.png') }}" alt="Tiktok Icon">
                <button class="tiktok-button"><a href="https://www.tiktok.com/" target="_blank">Visit Us</a></button>
            </div>
        </div>
    </div>


@endsection
