<div class="report-box">
    <h2 class="report-heading">Report for {{ $event->name }}</h2>
    <div class="report-details">
        <div class="details-left">
            <p><strong>Event Title</strong></p>
            <p>{{ $event->name }}</p>
            <p><strong>Event Venue</strong></p>
            <p>{{ $event->location }}</p>
            <p><strong>Event Description</strong></p>
            <p>{{ $event->description }}</p>
        </div>
        <div class="details-right">
            <p><strong>Event Date & Time</strong></p>
            <p>
                {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                at {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}
            </p>
            <p><strong>Event Activities</strong></p>
            <ul>
                @foreach($event->activities ?? [] as $activity)
                    <li>{{ $activity }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<table class="report-table">
    <thead>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Jabatan</th>
        </tr>
    </thead>
    <tbody>
        @if($event->organizer)
            <tr>
                <td>1</td>
                <td>{{ $event->organizer->name }}</td>
                <td>{{ $event->organizer->email }}</td>
                <td>{{ $event->organizer->jabatan }}</td>
            </tr>
        @else
            <tr>
                <td colspan="4">No organizer assigned</td>
            </tr>
        @endif
    </tbody>
</table>
