<nav>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('plans') }}" class="nav-link {{ request()->routeIs('plans') ? 'active' : '' }}">Plans</a></li>
        <li><a href="{{ route('mock-ssb.register') }}" class="nav-link {{ request()->routeIs('mock-ssb.register') ? 'active' : '' }}">Mock SSB</a></li>
        <li><a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Knowledge Hub</a></li>
        <li><a href="{{ route('pyqs.index') }}" class="nav-link {{ request()->routeIs('pyqs.*') ? 'active' : '' }}">NDA PYQs</a></li>
        <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
</nav>
