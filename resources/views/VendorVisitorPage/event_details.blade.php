@extends('components.layoutmain')

@section('title', 'Vendor & Visitor | Event Management System')

@section('content')

    @vite(['resources/css/main_css/vv_eventdetails.css', 'resources/js/app.js'])

<h2 class="title">Event Details</h2>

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

        <div class="top-event-details">
            <div class="event-title">
                <h1>{{ $event->name }}</h1>
            </div>

            <div class="button-group">
                @php
                    $now = \Carbon\Carbon::now();
                    $startRegister = \Carbon\Carbon::parse($event->start_register);
                    $endRegister = \Carbon\Carbon::parse($event->end_register);
                @endphp

                @if($now->between($startRegister, $endRegister))
                    <button><a href="{{ route('visitor.register', ['id' => $event->id]) }}">Pre-registration</a></button>
                @endif
            </div>
        </div>

        <div class="event-meta">
            <div>
                <strong>Event Description:</strong>{{ $event->description }}
            </div>

            <div class="date-time">
                <div class="date">
                    <strong>Event date:</strong><br>
                    @php
                        $startDate = \Carbon\Carbon::parse($event->start_datetime);
                        $endDate = \Carbon\Carbon::parse($event->end_datetime);
                    @endphp

                    @if ($startDate->isSameDay($endDate))
                        {{ $startDate->format('d-m-Y') }}
                    @else
                        {{ $startDate->format('d-m-Y') }} - {{ $endDate->format('d-m-Y') }}
                    @endif
                </div>
                <div class="time">
                    <strong>Event time:</strong><br>
                    {{ $startDate->format('h:i A') }} - {{ $endDate->format('h:i A') }}
                </div>
            </div>

            <div class="register-timeline">
                <strong>Registration timeline:</strong>
                @php
                    $startRegister = \Carbon\Carbon::parse($event->start_register);
                    $endRegister = \Carbon\Carbon::parse($event->end_register);
                @endphp
                {{ $startRegister->format('d M Y, h:i A') }} - {{ $endRegister->format('d M Y, h:i A') }}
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
