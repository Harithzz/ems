@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_suborganizer.css', 'resources/js/app.js'])

        <!-- Organizer Profile Picture -->
        <div class="main-container">
            <div class="image-container">
                <h2 class="org-title">Organizer picture</h2>
                @if ($organizershow->image)
                    <img class="org-image" src="{{ asset('storage/' . $organizershow->image) }}">
                @else
                    <img class="org-image" src="{{ asset('images_org/preview.png') }}">
                @endif
            </div>

            <div class="details-container">
                <!-- Add the headline/title here -->
                <h2 class="details-title">Details</h2>
                <div class="left-right-details">
                    <div class="left-details">
                        <div class="details-item">
                            <span>Name:</span>
                            <p>{{ $organizershow->name }}</p>
                        </div>
                        <div class="details-item">
                            <span>Email:</span>
                            <p>{{ $organizershow->email }}</p>
                        </div>
                        <div class="details-item">
                            <span>Jabatan:</span>
                            <p>{{ $organizershow->jabatan }}</p>
                        </div>
                    </div>

                    <div class="right-details">
                        <div class="details-item">
                            <span>Username:</span>
                            <p>{{ $organizershow->username }}</p>
                        </div>
                        <div class="details-item">
                            <span>Registered On:</span>
                            <p>{{ $organizershow->created_at->format('d M Y, H:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('organizerlists') }}" class="btn btn-secondary">Back to List</a>


@endsection
