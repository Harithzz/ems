@extends('components.layoutadmin')

@section('content')

    @vite(['resources/css/admin_css/admin_organizer.css', 'resources/js/app.js'])

    <h1 class="org-register-headline">Welcome to Admin Panel</h1>
    <p class="org-register-desc">admin - Organizer Lists - Register Organizer</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('organizer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-container">
            <div class="credentials-container">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <div class="mb-3 text-start">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" class="form-control" id="password" data-toggle="password" required>
                </div>
            </div>

            <div class="addetails-container">
                <label for="jabatan">Agency (Jabatan):</label>
                <select id="jabatan" name="jabatan" required>
                    <option class="select-agency" value="" disabled selected> - - - -  Please select  - - - - </option>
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

                <label for="image">Profile Picture:</label>
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">

                <div class="image-preview-container">
                    <img id="imagePreview" src="{{ asset('images_org/preview.png') }}" alt="Image Not Available">
                </div>
            </div>
        </div>

        <button type="submit" class="save-button">Save</button>
    </form>

<script>
    function previewImage(event) {
        var image = document.getElementById('imagePreview');
        var file = event.target.files[0];

        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                image.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            image.src = "{{ asset('images/default-placeholder.png') }}"; // Default image
        }
    }

    $("#password").password('toggle');

</script>

@endsection
