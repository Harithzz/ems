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

    <h3>Events assigned: </h3>

    <div class="container-tables">
        <div class="p-3 rounded shadow-sm card-eventlists">
            <div class="table-responsive">
                <table class="table text-left table-bordered clean-style-table">
                    <thead>
                        <tr>
                            <th>Event </th>
                            <th>Visitors</th>
                            <th>Activities</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($organizer->event as $event)
                            <tr>
                                <td>{{ $event->name }}</td>
                                <td>
                                    @if ($event->visitors->count())
                                        <ul>
                                            @foreach ($event->visitors as $visitor)
                                                <li>{{ $visitor->name }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">No visitors</span>
                                    @endif
                                </td>
                                <td>
                                    @if (is_array($event->activities))
                                        <ul>
                                            @foreach ($event->activities as $activity)
                                                <li>{{ $activity }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">No activities</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No events assigned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
