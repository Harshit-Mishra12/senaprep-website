<header id="header" class="@yield('header_class')">
    <div class="container nav-container">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="SenaPrep Logo">
            SENAPREP
        </a>

        @include('partials.navbar')

        <div class="mobile-nav-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>
