@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_suborganizer.css', 'resources/js/app.js'])

    <h2 class="edit-org-title">Edit Organizer</h2>
    <form action="{{ route('organizer.update', $organizeredit->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="image-section">
            <div class="image-wrapper">
                <img id="eventImage" src="{{ asset('storage/' . $organizeredit->image) }}" alt="Event Image">
                <button id="editButton" type="button" onclick="document.getElementById('imageInput').click();">
                    <img src="{{ asset('images_event/pencil.png') }}" alt="Upload">
                </button>
            </div>
            <input type="file" id="imageInput" name="image" class="hidden" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)">
        </div>

        <div class="name-username">
            <div class="name">
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="name" class="form-control" value="{{ $organizeredit->name }}" required>
                </div>
            </div>

            <div class="username">
                <div class="mb-3">
                    <label class="form-label">Username:</label>
                    <input type="text" name="username" class="form-control" value="{{ $organizeredit->username }}" required>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" value="{{ $organizeredit->email }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Agency (Jabatan):</label>
            <select id="jabatan" name="jabatan" class="form-control" value="{{ $organizeredit->jabatan }}" required>
                <option value="PDRM">PDRM (Polis Diraja Malaysia)</option>
                <option value="UPK">UPK (Unit Pengiring Khas)</option>
                <option value="APMM">APMM (Agensi Penguatkuasaan Maritim Malaysia)</option>
                <option value="JPM">JPM (Jabatan Penjara Malaysia)</option>
                <option value="JIM">JIM (Jabatan Imigresen Malaysia)</option>
                <option value="AADK">AADK (Agensi Antidadah Kebangsaan)</option>
                <option value="JPN">JPN (Jabatan Pendaftaran Negara Malaysia)</option>
                <option value="JPPM">JPPM (Jabatan Pendaftaran Pertubuhan Malaysia)</option>
                <option value="AKSEM">AKSEM (Agensi Kawalan Sempadan Malaysia)</option>
                <option value="ESSCOM">ESSCOM (Kawasan Keselamatan Khas Pantai Timur Sabah)</option>
                <option value="RELA">RELA (Jabatan Sukarelawan Malaysia)</option>
            </select>
        </div>


        <button type="submit" class="btn btn-primary">Update Organizer</button>
        <a href="{{ route('organizerlists') }}" class="btn btn-secondary">Cancel</a>
    </form>

    <script>
        function previewImage(event) {
            const image = document.getElementById('eventImage');
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    image.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

@endsection
