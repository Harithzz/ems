@extends('components.layoutmain')

@section('title', 'Vendor & Visitor | Event Management System')

@section('content')

    @vite(['resources/css/main_css/vendor_visitor.css', 'resources/js/app.js'])

    <div class="search-container">
        <div class="search-event-container">
            <p>Event:</p>
            <input type="text" placeholder="Search events..." class="search-input">
            <button class="search-button">
                <img src="{{ asset('images_vendorvisitor/search.png') }}" alt="Search Icon">
            </button>
        </div>
    </div>

    <div class="events-container">
        <h3 style = "margin-bottom: 20px;">Events</h3>

        <div class="event-list">
            @foreach($events as $event)
                <div class="event-box">
                    <a href="{{ route('vendorvisitor.eventdetails', $event->id) }}">
                        <!-- Display event image -->

                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}" class="event-image">

                        <div class="event-details">
                            <h3 class="event-name" data-original-name="{{ $event->name }}">{{ $event->name }}</h3>
                            <p class="event-location"> <img src="{{ asset('images_vendorvisitor/location.png') }}" alt="location Icon"> {{ $event->location }}</p>
                            <p class="event-date">
                                <img src="{{ asset('images_vendorvisitor/date.png') }}" alt="calender Icon">
                                {{ \Carbon\Carbon::parse($event->start_datetime)->format('d-m-Y \a\t h:i A') }}
                            </p>

                            <h3 style="text-align: center; margin-top: 10px; font-size: 13px;">Event registration:</h3>

                            <!-- Status Badge -->
                            @php
                            $now = \Carbon\Carbon::now();

                            if ($now->between($event->start_register, $event->end_register)) {
                                $status = 'Opened';
                                $badgeClass = 'status-opened';
                            } elseif ($now->lt($event->start_register)) {
                                $status = 'Upcoming';
                                $badgeClass = 'status-upcoming';
                            } else {
                                $status = 'Closed';
                                $badgeClass = 'status-closed';
                            }
                            @endphp

                            <p class="text-center">
                                <span class="status-badge {{ $badgeClass }}">
                                    {{ $status }}
                                </span>
                            </p>

                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="container-eventscard">
            <div class="notifications-container d-flex">
                <div class="p-3 me-3 card-event d-flex align-items-center">
                    <img src="{{ asset('images_admin/eventicon.png') }}" alt="Events Icon" class="me-3">
                    <h2 class="m-0 card-title">Events: <br> {{ $eventCount }}</h2>
                </div>
                <div class="p-3 card-finevent d-flex align-items-center">
                    <img src="{{ asset('images_admin/finevent.png') }}" alt="Finished event Icon" class="me-3">
                    <h2 class="m-0 card-title">Finished events: <br> {{ $finishedEvents }}</h2>
                </div>
                <div class="p-3 card-goevent d-flex align-items-center">
                    <img src="{{ asset('images_admin/ongoevent.png') }}" alt="Finished event Icon" class="me-3">
                    <h2 class="m-0 card-title">Upcoming events: <br> {{ $upcomingEvents }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-container">
        <div class="bottom-content">
            <div class="general-section">
                <h3>
                    <img src="{{ asset('images/weblogo.png') }}" alt="Bootstrap" width="90" height="90">
                </h3>
                <p>Event management platform developed for government agencies.</p>
                <p>© Copyright, Event Malaysia</p>
            </div>

            <div class="links-section">
                <h5>Quick Links</h5>
                <p><a href="{{ route('mainpage.home') }}">Home</a></p>
                <p><a href="{{ route('mainpage.about') }}">About Us</a></p>
                <p><a href="{{ route('mainpage.contact') }}">Contact</a></p>
            </div>

            <div class="events-section">
                <h5>Events</h5>
                @foreach($events as $event)
                    <p>{{ $event->name }}</p>
                @endforeach
            </div>

            <div class="contact-section">
                <h5>Contact Us</h5>
                <p>KEMENTERIAN DALAM NEGERI</p>
                <p>
                    Aras 1-6, Bangunan MKN Embassy Techzone,<br>
                    Blok B, No. 2300 Jalan Teknokrat 2,<br>
                    63000 Cyberjaya, Sepang<br>
                    Selangor Darul Ehsan.
                </p>
                <p>
                    E: helpdesk_eventmas@kdn.gov.my<br>
                    T: 03-8892 7433<br>
                    Waktu Berurusan : 8:00 am - 5:00 pm
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('.search-input');
        const eventBoxes = document.querySelectorAll('.event-box');

        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();

            eventBoxes.forEach(box => {
                const nameEl = box.querySelector('.event-name');
                const originalName = nameEl.getAttribute('data-original-name');
                const lowerName = originalName.toLowerCase();

                if (query === '') {
                    nameEl.innerHTML = originalName; // Reset cleanly
                    return;
                }

                const startIndex = lowerName.indexOf(query);

                if (startIndex !== -1) {
                    const endIndex = startIndex + query.length;

                    const highlighted = `
                        ${originalName.substring(0, startIndex)}
                        <span style="background-color: orange; color: black;">
                            ${originalName.substring(startIndex, endIndex)}
                        </span>
                        ${originalName.substring(endIndex)}
                    `;

                    nameEl.innerHTML = highlighted;
                } else {
                    nameEl.innerHTML = originalName; // Reset if not matched
                }
            });
        });
    });
    </script>




@endsection
