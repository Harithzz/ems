@extends('components.layoutadmin')

@section('content')
    @vite(['resources/css/admin_css/admin_report.css', 'resources/js/app.js'])

    <h1 class="report-title">Welcome to Admin Panel</h1>
    <p class="report-desc">admin - Report</p>

    <div class="main-container">
        <div class="filter-section">
            <div class="filter-group">
                <label for="event" class="filter-label">Event</label
                <select id="event" class="filter-dropdown">
                    @foreach($events as $eventItem)
                        <option value="{{ $eventItem->id }}">{{ $eventItem->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="filter-btn">Filter</button>
            <button class="print-btn">Print</button>
        </div>

        @isset($event)
        {{-- Display single event if viewing specific event --}}
        @include('admin.partials.event_report', ['event' => $event])
        @else
            {{-- Display all events --}}
            @foreach($events as $event)
                @include('admin.partials.event_report', ['event' => $event])
            @endforeach
        @endisset
    </div>

    <script>
        document.getElementById('event').addEventListener('change', function() {
        const eventId = this.value;
            if (eventId) {
                window.location.href = `/admin/report/${eventId}`;
            }
        });
    </script>
@endsection
