@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_subevent.css', 'resources/js/app.js'])

    <h2>Event Details</h2>
    <hr/>

    <div class="event-container">
        <!-- Event Banner -->
        <div class="event-banner">
            @if ($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" alt="Event Image">
            @else
                <p>No image uploaded</p>
            @endif
        </div>

        <!-- Event Details -->
        <div class="event-details">
            <h1 class="event-title">{{ $event->name }}</h1>

            <div class="event-meta">
                <div>
                    <strong>Event Description:</strong>{{ $event->description }}
                </div>

                <div class="date-time">
                    <div class="date">
                        <strong>Event date:</strong><br>{{ $event->date }}
                    </div>
                    <div class="time">
                        <strong>Event time:</strong><br>{{ $event->time }}
                    </div>
                </div>

                <div>
                    <strong>Location:</strong>{{ $event->location }}
                </div>
            </div>


            <!-- Contact Section -->
            <div class="contact-section">
                <h2>Organizer</h2>
                    <div class="contact-card">
                        <p><strong>{{ $event->organizer->name }}</strong></p>
                        <p><img src="{{ asset('images_org/jabatan.png') }}" alt="jabatan icon" class="org-icon">{{ $event->organizer->jabatan }}</p>
                        <p><img src="{{ asset('images_org/email.png') }}" alt="email icon" class="org-icon">{{ $event->organizer->email }}</p>
                    </div>
            </div>
        </div>
    </div>

@endsection
