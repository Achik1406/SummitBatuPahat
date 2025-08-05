<div class="logo-bar">
    <img src="{{ asset('images/logo/logo.png') }}" alt="Summit Logo">
</div>

<nav class="main-navbar">
    <ul class="nav-menu">
        <li><a href="{{ route('welcome') }}" class="{{ Request::routeIs('welcome') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('accommodation') }}" class="{{ Request::routeIs('accommodation') ? 'active' : '' }}">Rooms</a></li>
        <li><a href="{{ route('facilities') }}" class="{{ Request::routeIs('facilities') ? 'active' : '' }}">Facilities</a></li>
        <li><a href="{{ route('attraction') }}" class="{{ Request::routeIs('attraction') ? 'active' : '' }}">Attraction</a></li>
        <li><a href="{{ route('promotion') }}" class="{{ Request::routeIs('promotion') ? 'active' : '' }}">Promotion</a></li>
        <li><a href="{{ route('events') }}" class="{{ Request::routeIs('events') ? 'active' : '' }}">Meetings & Events</a></li>
        <li><a href="{{ route('gallery') }}" class="{{ Request::routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
        <li><a href="{{ route('contact') }}" class="{{ Request::routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
</nav>
