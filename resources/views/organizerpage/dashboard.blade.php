@extends('components.layoutorganizer')

@section('content')

    @vite(['resources/css/organizer_css/dashboard_styles.css', 'resources/js/app.js'])

    <h2>Welcome, {{ $organizer->name }}</h2>

    <div class="container-eventscard">
        <div class="notifications-container d-flex">
            <div class="p-3 me-3 card-event d-flex align-items-center">
                <img src="{{ asset('images_admin/eventicon.png') }}" alt="Events Icon" class="me-3">
                <h2 class="m-0 card-title">Events assigned: <br> {{ $totalEvents }}</h2>
            </div>
            <div class="p-3 card-organizer d-flex align-items-center">
                <img src="{{ asset('images_admin/organizers.png') }}" alt="Organizer Icon" class="me-3">
                <h2 class="m-0 card-title">Upcoming events: <br> {{ $upcomingEvents }}</h2>
            </div>
            <div class="p-3 card-finevent d-flex align-items-center">
                <img src="{{ asset('images_admin/finevent.png') }}" alt="Finished event Icon" class="me-3">
                <h2 class="m-0 card-title">Finished events: <br> {{ $finishedEvents }}</h2>
            </div>
            <div class="p-3 card-goevent d-flex align-items-center">
                <img src="{{ asset('images_admin/ongoevent.png') }}" alt="Finished event Icon" class="me-3">
                <h2 class="m-0 card-title">Total visitors: <br> {{ $totalVisitors }}</h2>
            </div>
        </div>
    </div>

    <h2>Events assigned: </h2>

    <div class="container-tables">
        <div class="p-3 rounded shadow-sm card-eventlists">
            <table class="table table-striped table-bordered" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f1f1f1;">
                        <th style="padding: 10px; text-align: left;">Event system</th>
                        <th style="padding: 10px; text-align: left;">Visitors</th>
                        <th style="padding: 10px; text-align: left;">Activities</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizer->event as $event)
                        <tr>
                            <td style="padding: 10px;">{{ $event->name }}</td>

                            <td style="padding: 10px;">
                                @if ($event->visitors->count())
                                    <ul style="padding-left: 18px;">
                                        @foreach ($event->visitors as $visitor)
                                            <li>{{ $visitor->name }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <em>No visitors</em>
                                @endif
                            </td>

                            <td style="padding: 10px;">
                                @if (is_array($event->activities))
                                    <ul style="padding-left: 18px;">
                                        @foreach ($event->activities as $activity)
                                            <li>{{ $activity }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <em>No activities</em>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding: 10px;">No events assigned yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <h3 class="recent-activity">Events assigned: </h3>
    <ul>
        @forelse($organizer->event as $event)
            <li>{{ $event->name ?? 'Untitled Event' }} (ID: {{ $event->id }})</li>
        @empty
            <li>No events registered yet.</li>
        @endforelse
    </ul>


@endsection
