<nav class="navbar navbar-expand-lg navbar-light bg-light customAdmin-navbar">
    <div class="customAdmin-navbarLeft">
        <!-- Hamburger Menu Button -->
        <img src="{{ asset('images_admin/hamburger.png') }}" alt="Hamburger Icon" id="toggleSidebar" class="hamburger-icon">
    </div>

    <div class="customAdmin-navbarRight">
        <form id="logoutForm" action="{{ route('admin.logout') }}" method="POST">
            @csrf
             <!-- Replace the button with the "open door" icon -->
             <img src="{{ asset('images_admin/logout.png') }}" alt="Logout Icon" class="logout-icon" onclick="document.getElementById('logoutForm').submit();">
        </form>
    </div>
</nav>
