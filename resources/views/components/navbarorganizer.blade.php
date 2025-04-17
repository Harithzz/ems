<nav class="navbar customAdmin-navbar">
    <div class="navbar-content">
        <!-- Left Side (Hamburger) -->
        <div class="navbar-left">
            <div >
                <!-- Hamburger Menu Button -->
                <img src="{{ asset('images_organizerpage/hamburger.png') }}" alt="Hamburger Icon" id="toggleSidebar" class="hamburger">
            </div>
        </div>

        <!-- Right Side (Profile) -->
        <div class="navbar-right">
            <div class="profile-menu" id="profileMenu">
                <img src="https://via.placeholder.com/40" alt="Profile" class="profile-pic" id="profilePic" />

                <div class="dropdown" id="dropdownMenu"> 
                    <a href="#">Profile</a>
                    <form id="logoutForm" action="{{ route('mainpage.home') }}" method="GET" style="margin: 0;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

