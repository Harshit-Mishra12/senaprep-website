<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4 class="logo">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="SenaPrep Logo - Smart Preparation for NDA Exam" loading="lazy">
                    SENAPREP
                </h4>

                <p style="color: var(--text-secondary);">Your ultimate companion for NDA exam preparation. Aim High, Achieve More.</p>
                @yield('footer_tagline')
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('plans') }}">Pricing Plans</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul class="footer-links" style="color: var(--text-secondary);">
                    <li><i class="fas fa-envelope"></i> support@senaprep.in</li>
                    <li><i class="fas fa-map-marker-alt"></i> New Delhi, India</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 SenaPrep. All rights reserved.</p>
            <p style="font-size: 0.8rem; margin-top: 5px; opacity: 0.8;">SenaPrep is a product of Boxinall Softech Pvt Ltd.</p>
        </div>
    </div>
</footer>
