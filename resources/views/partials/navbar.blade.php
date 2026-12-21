<nav>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('plans') }}" class="nav-link {{ request()->routeIs('plans') ? 'active' : '' }}">Plans</a></li>
        <li><a href="{{ route('pyqs.index') }}" class="nav-link {{ request()->routeIs('pyqs.*') ? 'active' : '' }}">NDA PYQs</a></li>
        <li><a href="{{ route('qbank.index') }}" class="nav-link {{ request()->routeIs('qbank.*') ? 'active' : '' }}">Question Bank</a></li>
        <li><a href="{{ route('current-affairs') }}" class="nav-link {{ request()->routeIs('current-affairs') ? 'active' : '' }}">Current Affairs</a></li>
        <li><a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Knowledge Hub</a></li>
        <li style="margin-left: 10px;">
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm" style="font-weight: 700;">
                <i class="fab fa-google-play"></i> App
            </a>
        </li>
    </ul>
</nav>
