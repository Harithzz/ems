<nav class="navbar navbar-light">
    <div class="container-fluid">

        <!-- Logo on navigation menu -->
        <div>
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/weblogo.png') }}" alt="Bootstrap" width="60" height="60">
            </a>
        </div>

        <!-- Tabs on navigation menu -->
        <div class="nav justify-content-end">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mainpage.home') ? 'active' : '' }}" href="{{ route('mainpage.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mainpage.about') ? 'active' : '' }}" href="{{ route('mainpage.about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mainpage.contact') ? 'active' : '' }}" href="{{ route('mainpage.contact') }}">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
