<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/main_css/visitor_register.css', 'resources/js/app.js'])

    <title>Register for Event</title>
</head>
<body>
    <div class="container">
        <h1>Visitor Registration</h1>

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/vendorvisitor/event_details/' . $event->id . '/register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address">
            </div>

            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input type="text" id="phone_number" name="phone_number" placeholder="Enter your phone number">
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" placeholder="Enter your full address"></textarea>
            </div>

            <div class="form-group">
                <label for="agency">Agency:</label>
                <select id="agency" name="agency" required>
                    <option value="" disabled selected>Select your agency</option>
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

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="" disabled selected>Select your category</option>
                    <option value="awam">Kakitangan awam</option>
                    <option value="swasta">Kakitangan swasta</option>
                    <option value="politik">Ahli politik</option>
                    <option value="antarabangsa">Antarabangsa</option>
                </select>
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
