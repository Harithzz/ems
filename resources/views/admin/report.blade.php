@extends('components.layoutadmin')

@section('content')
    @vite(['resources/css/admin_css/admin_report.css', 'resources/js/app.js'])

    <h1 class="report-title">Welcome to Admin Panel</h1>
    <p class="report-desc">admin - Report</p>

    <div class="main-container">
        <div class="filter-section">
            <div class="filter-group">
                <label for="event" class="filter-label">Event</label>
                <select id="event" class="filter-dropdown">
                    <option value="">-- All Events --</option>
                    @foreach($allEvents as $eventItem)
                        <option value="{{ $eventItem->id }}" {{ isset($selectedEvent) && $selectedEvent->id == $eventItem->id ? 'selected' : '' }}>
                            {{ $eventItem->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button id="filter-btn" class="filter-btn">Filter</button>
            <button id="print-btn" class="print-btn">Print</button>
        </div>

        @if(isset($selectedEvent) && $selectedEvent instanceof \App\Models\CreateEvent)
            @include('admin.partials.event_report', ['event' => $selectedEvent])
        @else
            @foreach($allEvents as $eventItem)
                @include('admin.partials.event_report', ['event' => $eventItem])
            @endforeach
        @endif
    </div>

    <script>
        const baseUrl = "{{ url('/admin/report') }}";
        document.getElementById('filter-btn').addEventListener('click', function () {
            const eventId = document.getElementById('event').value;
            window.location.href = eventId ? `${baseUrl}/${eventId}` : `${baseUrl}`;
        });

        document.getElementById('print-btn').addEventListener('click', function () {
            window.print();
        });
    </script>
@endsection
