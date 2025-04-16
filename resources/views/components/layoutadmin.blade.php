<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/admin_css/admin_dashboard.css', 'resources/js/app.js'])

    <title>Admin Page | Event Management System</title>

</head>
<body>

    @include('components.navbaradmin')

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <img src="{{ asset('images/weblogo.png') }}" alt="CompanyLogoHamburgMenu" class="sidebar-logo">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <img src="{{ asset('images_sidebar/dashboard.png') }}" alt="Dashboard" class="dash-icon"> Dashboard
        </a>
        <a href="{{ route('eventlists') }}" class="{{ request()->routeIs('eventlists') ? 'active' : '' }}">
            <img src="{{ asset('images_sidebar/eventlist.png') }}" alt="Events" class="event-icon"> Event List
        </a>
        <a href="{{ route('organizerlists') }}" class="{{ request()->routeIs('organizerlists') ? 'active' : '' }}">
            <img src="{{ asset('images_sidebar/organizerlist.png') }}" alt="Organizers" class="org-icon"> Organizer List
        </a>
        <a href="{{ route('report') }}" class="{{ request()->routeIs('report') ? 'active' : '' }}">
            <img src="{{ asset('images_sidebar/report.png') }}" alt="Report" class="report-icon"> Report
        </a>
    </div>

    <!-- Page Content -->
    <div class="content" id="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById("toggleSidebar").addEventListener("click", function () {
        let sidebar = document.getElementById("sidebar");
        let content = document.getElementById("content");
        let navbar = document.querySelector(".customAdmin-navbar");

        sidebar.classList.toggle("open");

        if(sidebar.classList.contains("open")){
            content.style.marginLeft = "250px";
            navbar.style.marginLeft = "250px";
        }
        else{
            content.style.marginLeft = "0";
            navbar.style.marginLeft = "0";
        }

        });
    </script>
</body>
</html>
