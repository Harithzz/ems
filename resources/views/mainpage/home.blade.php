@extends('components.layoutmain')

@section('title', 'Home | Event Management System')

@section('content')

    @vite(['resources/css/main_css/home_styles.css', 'resources/js/app.js'])

    <div class="content-wrapper">
        <div class="paragraph-container">
            <h1>Event <br> Management <br> System</h1>
            <br>
            <p>
                Event Malaysia is a powerful event management and registration platform that streamlines event planning,
                vendor participation, and attendee registration. It enables organizers to manage events, vendors to set
                up booths and surveys, and visitors to register and check in via QR codes, all while providing real-time
                analytics for a seamless experience.
            </p>
        </div>

        <!-- Button section -->
        <div class="button-container">
            <a href="{{ route('organizer.login') }}" class="btn-custom">Organizer</a>
            <a href="{{ route('vendorvisitor') }}" class="btn-custom">Vendor and Visitor</a>
        </div>

        <div class="admin-link">
            <a href="{{  route('admin.login') }}" class="btn-admin">Login as admin</a>
        </div>

    </div>
@endsection
