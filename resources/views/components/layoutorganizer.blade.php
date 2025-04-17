<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/organizer_css/navbar_sidebar_styles.css', 'resources/js/app.js'])

    <title>Organizer | Event Management System</title>
</head>
<body>

    @include('components.navbarorganizer')

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <img src="{{ asset('images/weblogo.png') }}" alt="CompanyLogoHamburgMenu" class="sidebar-logo">
            <a href="{{ route('organizer.dashboard', ['id' => session('organizer_id')] ) }}">
                <img src="{{ asset('images_organizerpage/dashboard.png') }}" alt="Dashboard" class="dash-icon">
                Dashboard
            </a>
            <a href="{{ route('organizer.event') }}">
                <img src="{{ asset('images_organizerpage/event.png') }}" alt="Event" class="event-icon">
                My Events
            </a>
    </div>

    <div class="content" id="content">
        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const navbar = document.querySelector('.customAdmin-navbar');

        if (toggleSidebar) {
            toggleSidebar.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                if (sidebar.classList.contains('open')) {
                    content.style.marginLeft = '250px';
                    navbar.style.marginLeft = '250px';
                } else {
                    content.style.marginLeft = '0';
                    navbar.style.marginLeft = '0';
                }
            });
        }

        const profilePic = document.getElementById('profilePic');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const profileMenu = document.getElementById('profileMenu');

        if (profilePic && dropdownMenu && profileMenu) {
            profilePic.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', (event) => {
                if (!profileMenu.contains(event.target)) {
                    dropdownMenu.style.display = 'none';
                }
            });
        }
    });
    </script>

</body>
</html>
