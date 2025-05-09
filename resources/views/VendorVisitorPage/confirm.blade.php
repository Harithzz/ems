<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/main_css/visitor_register.css', 'resources/js/app.js'])
    <title>Confirm Attendance</title>
</head>
<body>
    <div class="container">
        <h1>Confirm Attendance</h1>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('visitor.markPresent', $visitor->id) }}">
            @csrf

            <div class="form-group">
                <label>Name:</label>
                <input type="text" value="{{ $visitor->name }}" readonly>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" value="{{ $visitor->email }}" readonly>
            </div>

            <div class="form-group">
                <label>Phone Number:</label>
                <input type="text" value="{{ $visitor->phone_number }}" readonly>
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea readonly>{{ $visitor->address }}</textarea>
            </div>

            <div class="form-group">
                <label>Agency:</label>
                <input type="text" value="{{ $visitor->agency }}" readonly>
            </div>

            <div class="form-group">
                <label>Category:</label>
                <input type="text" value="{{ $visitor->category }}" readonly>
            </div>

            <button type="submit">Sahkan Kehadiran</button>
        </form>
    </div>
</body>
</html>
