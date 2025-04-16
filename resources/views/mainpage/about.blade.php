@extends('components.layoutmain')

@section('title', 'About | Event Management System')

@section('content')

    @vite(['resources/css/main_css/about_styles.css', 'resources/js/app.js'])

    <div class="about-information">
        <h1 class="about-title">About Us</h1>

        <div class="icon-text-container">
            <img src="{{ asset('images_about/event.png') }}" alt="Event icon" class="event-icon">
            <div class="text-context">
                <h2 class="event-title">Event Management System (EMS) </h2>
                <p class="event-context">Event Management System (EMS) is an event management platform developed for every government agencies' use.
                    It has various features to simplify the organization of events in the agency.
                    The features include events registration, participants registration, attendance
                    slip and distribution of presentation materials. MyGovEvent is an event management
                     platform developed for every government agencies' use. It has various features to
                     simplify the organization of events in the agency. The features include events
                     registration, participants registration, attendance slip and distribution of
                     presentation materials.</p>
            </div>
        </div>
    </div>

    <div class="visi-misi-information">
        <h1 class="visi-title">Vision</h1>
        <p class="visi-context">
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            Realizing Digital Government Initiative Towards Smart Country
            <br>
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            Improve Project Management to Produce Better and Effective Output
            <br>
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            Motivate All Government Agencies and Empowering Events Management in Malaysia
            <br>
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            To Enhance Service Delivery by Prioritizing the People
        </p>

        <h1 class="misi-title">Mission</h1>
        <p class="misi-context">
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            To Provide Event Management Facilities for the Government Agencies in Providing Services to the People
            <br>
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            To Promote the Culture of Digital Technology in the Management of Daily Work
            <br>
            <img src="{{ asset('images_about/tick.png') }}" alt="tick icon" class="tick-icon">
            To Improve the Quality of Services and Efficiency of Civil Servants
            <br>
        </p>

    </div>

@endsection
