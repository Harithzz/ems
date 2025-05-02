@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_subevent.css', 'resources/js/app.js'])

    <h2 class="edit-event-title">Edit Event</h2>
    <hr/>

    <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="main-container">
            <div class="left-container">
                <div class="pic-activity-container">
                    <div class="pic-container">
                        <div class="pic-content">
                            @if ($event->image)
                                <img class="current-image" id="current-image" src="{{ asset('storage/' . $event->image) }}" width="200" style="margin-bottom: 10px;">
                            @else
                                <img class="current-image" id="current-image" src="#" alt="No image" style="display: none; margin-bottom: 10px;" width="200">
                            @endif
                        </div>
                        <div style="text-align: center;">
                            <input type="file" id="image-upload" name="image" style="display: none;">
                            <button type="button" class="image-button" id="update-image-button" onclick="document.getElementById('image-upload').click()">
                                Update Image
                            </button>
                        </div>
                    </div>

                    <div class="actvities-container">
                        <label>Activities:</label>
                        @php
                            $selectedActivities = is_array($event->activities) ? $event->activities : json_decode($event->activities, true);
                        @endphp

                        <input class="activity-input" type="checkbox" id="booths" name="activities[]" value="Booths" {{ in_array('Booths', $selectedActivities) ? 'checked' : '' }}>
                        <label class="activity-label" for="booths">Booths</label>

                        <input class="activity-input" type="checkbox" id="show" name="activities[]" value="Show" {{ in_array('Show', $selectedActivities) ? 'checked' : '' }}>
                        <label class="activity-label" for="show">Show</label>

                        <input class="activity-input" type="checkbox" id="games" name="activities[]" value="Games" {{ in_array('Games', $selectedActivities) ? 'checked' : '' }}>
                        <label class="activity-label" for="games">Games</label>

                        <input class="activity-input" type="checkbox" id="special_guest" name="activities[]" value="Special Guest" {{ in_array('Special Guest', $selectedActivities) ? 'checked' : '' }}>
                        <label class="activity-label" for="special_guest">Special Guest</label>
                    </div>
                </div>
            </div>



            <div class="right-container">
                <div class="general-venue-container">
                    <div class="general-container">
                        <label>Event Name:</label>
                        <input type="text" name="name" value="{{ old('name', $event->name) }}" required>

                        <label>Organizer:</label>
                        <select name="organizer_id" required>
                            @foreach ($organizers as $organizer)
                                <option value="{{ $event->organizer_id }}" {{ $event->organizer_id == $organizer->name ? 'selected' : '' }}>
                                    {{ $organizer->name }}
                                </option>
                            @endforeach
                        </select>

                        <label>Description:</label>
                        <textarea name="description">{{ old('description', $event->description) }}</textarea>
                    </div>

                    <div class="venue-container">
                        <label>Location:</label>
                        <input type="text" name="location" class="location-input" value="{{ old('location', $event->location) }}" required>

                        <div class="datetime-row">
                            <div class="time-section">
                                <!-- Time -->
                                <label for="start_datetime">Start Date & Time:</label>
                                <input type="datetime-local" name="start_datetime" id="start_datetime"
                                value="{{ old('start_datetime', \Carbon\Carbon::parse($event->start_datetime)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="date-section">
                                <!-- Date -->
                                <label for="end_datetime">End Date & Time:</label>
                                <input type="datetime-local" name="end_datetime" id="end_datetime"
                                value="{{ old('end_datetime', \Carbon\Carbon::parse($event->end_datetime)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>

                        <div class="datetime-row">
                            <div class="time-section">
                                <!-- Time -->
                                <label for="start_register">Start registration of event</label>
                                <input type="datetime-local" name="start_register" id="start_register"
                                value="{{ old('start_register', \Carbon\Carbon::parse($event->start_register)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="date-section">
                                <!-- Date -->
                                <label for="end_register">End registration of event</label>
                                <input type="datetime-local" name="end_register" id="end_register"
                                value="{{ old('end_register', \Carbon\Carbon::parse($event->end_register)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="update-event" type="submit">Update Event</button>
    </form>

    <script>
        document.getElementById('image-upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('current-image').src = e.target.result;
                    document.getElementById('current-image').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
