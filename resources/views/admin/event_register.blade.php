@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_event.css', 'resources/js/app.js'])

<h1 class="event-register-headline">Welcome to Admin Panel</h1>
<p class="event-register-desc">admin - Event Lists - Register Events</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="card-container-top">
        <div class="image-card">
            <div class="image-card-body">
                <!-- Event Image -->
                <h2 class="img-title"><label for="image">Event Picture</label></h2>
                <div class="upload-box">
                    <!-- Preview Image -->
                    <img id="preview" src="{{ asset('images_event/preview.png') }}" alt="Thumbnail" class="upload-preview">

                    <!-- Hidden File Input -->
                    <input type="file" id="imageUpload" name="image" accept="image/*" onchange="previewImage(event)">

                    <!-- Custom Button (Replace with Pencil Icon) -->
                    <label for="imageUpload" class="upload-btn">
                        <img src="{{ asset('images_event/pencil.png') }}" alt="Upload">
                    </label>
                </div>

                <p class="upload-desc">Set the product thumbnail image. Only *.png, *.jpg, and *.jpeg image files are accepted.</p>
            </div>
        </div>

        <div class="general-card">
            <div class="general-card-body">
                <h2 class="general-title">General</h2>

                <div class="general-form-group">
                    <!-- Event Name -->
                    <label for="name">Event Name:</label>
                    <input type="text" id="name" name="name" required>

                    <!-- Organizer Name (Dropdown) -->
                    <label for="organizer_id">Organizer Name:</label>
                    <select id="organizer_id" name="organizer_id" required>
                        <option value="" disabled selected>-- Select Organizer --</option>
                        @foreach($organizers as $organizer)
                            <option value="{{ $organizer->id }}">{{ $organizer->name }}</option>
                        @endforeach
                    </select>

                    <!-- Description -->
                    <label for="description">Description:</label>
                    <textarea id="description" name="description"></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card-container-bottom">
        <div class="activities-card">
            <div class="actvities-card-body">
            <!-- Activities (Checkboxes) -->
            <h2 class="activity-title">Activities</h2>
                <div class="activity-form-group">
                    <input class="activity-input" type="checkbox" id="booths" name="activities[]" value="Booths">
                    <label class="activity-label" for="booths">Booths</label>

                    <input class="activity-input" type="checkbox" id="show" name="activities[]" value="Show">
                    <label class="activity-label" for="show">Show</label>

                    <input class="activity-input" type="checkbox" id="special_guest" name="activities[]" value="Special Guest">
                    <label class="activity-label" for="special_guest">Special Guest</label>

                    <input class="activity-input" type="checkbox" id="games" name="activities[]" value="Games">
                    <label class="activity-label" for="games">Games</label>
                </div>
            </div>
        </div>

        <div class="venue-time-card">
            <div class="venue-time-card-body">
                <h2 class="venue-time-title">Venue & Time</h2>

                <div class="vt-form-group">
                    <!-- Location -->
                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" class="location-input" required>

                    <div class="datetime-row">
                        <div class="time-section">
                            <!-- Time -->
                            <label for="start_datetime">Start Date & Time:</label>
                            <input type="datetime-local" name="start_datetime" id="start_datetime" required>
                        </div>
                        <div class="date-section">
                            <!-- Date -->
                            <label for="end_datetime">End Date & Time:</label>
                            <input type="datetime-local" name="end_datetime" id="end_datetime" required>
                        </div>
                    </div>

                    <div class="datetime-row">
                        <div class="time-section">
                            <!-- Time -->
                            <label for="start_register">Start registration of event</label>
                            <input type="datetime-local" name="start_register" id="start_register" required>
                        </div>
                        <div class="date-section">
                            <!-- Date -->
                            <label for="end_register">End registration of event</label>
                            <input type="datetime-local" name="end_register" id="end_register" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="submit-event" type="submit">Register Event</button>

</form>

<script>
    function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var preview = document.getElementById('preview');
        preview.src = reader.result;
    }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection
