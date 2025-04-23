@extends('components.layoutadmin')

@section('content')
<h1 class="dashtitle">Welcome to Admin Panel</h1>
<p class="dashdesc">admin - Dashboard</p>

<div class="container-eventscard">
    <div class="notifications-container d-flex">
        <div class="p-3 me-3 card-event d-flex align-items-center">
            <img src="{{ asset('images_admin/eventicon.png') }}" alt="Events Icon" class="me-3">
            <h2 class="m-0 card-title">Events: <br> {{ $eventCount }}</h2>
        </div>
        <div class="p-3 card-organizer d-flex align-items-center">
            <img src="{{ asset('images_admin/organizers.png') }}" alt="Organizer Icon" class="me-3">
            <h2 class="m-0 card-title">Organizers: <br> {{ $organizerCount }}</h2>
        </div>
        <div class="p-3 card-finevent d-flex align-items-center">
            <img src="{{ asset('images_admin/finevent.png') }}" alt="Finished event Icon" class="me-3">
            <h2 class="m-0 card-title">Finished events: <br> {{ $finishedEventsCount }}</h2>
        </div>
        <div class="p-3 card-goevent d-flex align-items-center">
            <img src="{{ asset('images_admin/ongoevent.png') }}" alt="Finished event Icon" class="me-3">
            <h2 class="m-0 card-title">Upcoming events: <br> {{ $upcomingEventsCount }}</h2>
        </div>
    </div>
</div>

<div class="container-tables">
    <!-- Events table -->
    <div class="p-3 rounded shadow-sm card-eventlists">
        <h2 class="title-eventlists d-flex">List Of Events</h2>
        <!-- Table -->
        <div class="table-responsive">
            <table class="table text-center table-hover table-bordered" id="eventTable">
                <thead class="table-head">
                    <tr>
                        <th>No.</th>
                        <th>Event Name</th>
                        <th>Organizer</th>
                        <th>Location</th>
                        <th>Event Begins</th>
                        <th>Event Ends</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                    <tr>
                        <td>{{ $loop->iteration + ($events->currentPage() - 1) * $events->perPage() }}</td>
                        <td>{{ $event->name }}</td>
                        <td>{{ $event->organizer->name ?? 'N/A' }}</td>
                        <td>{{ $event->location }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($event->start_datetime)->format('D, d M Y, h:i A') }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($event->end_datetime)->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-muted">No events found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Organizers table -->
    <div class="p-3 rounded shadow-sm card-organizerlists">
        <h2 class="title-eventlists d-flex">List Of Organizers</h2>
        <!-- Table -->
        <div class="table-responsive">
            <table class="table text-center table-hover table-bordered">
                <thead class="table-head">
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($organizers as $organizer)
                    <tr>
                        <td>{{ $loop->iteration + ($organizers->currentPage() - 1) * $organizers->perPage() }}</td>
                        <td>{{ $organizer->name }}</td>
                        <td>{{ $organizer->username }}</td>
                        <td>{{ $organizer->email }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-muted">No organizers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="container-statistic">
    <div class="p-3 rounded shadow-sm card-bargraph">
        <h2 class="title-eventlists d-flex">Statistical report</h2>
    </div>
</div>

@endsection
