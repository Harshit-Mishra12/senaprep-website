<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <a href="{{ route('home') }}" class="logo" style="margin-bottom: 16px; display: inline-flex;">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="SenaPrep Logo - Smart Preparation for NDA Exam" loading="lazy">
                    SENAPREP
                </a>

                <p style="color: rgba(255, 255, 255, 0.75); font-size: 0.95rem; margin-bottom: 15px; line-height: 1.6;">
                    SenaPrep is India's leading digital platform for UPSC National Defence Academy (NDA) examination practice. Prepare smarter, attempt real-time mock tests, and achieve your uniform dreams.
                </p>
                @yield('footer_tagline')
                
                <div style="display: flex; gap: 14px; margin-top: 20px;">
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" style="color: var(--accent-gold); font-size: 1.2rem;" aria-label="Google Play Store"><i class="fab fa-google-play"></i></a>
                    <a href="mailto:senaprep@gmail.com" style="color: var(--accent-gold); font-size: 1.2rem;" aria-label="Email Support"><i class="fas fa-envelope"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Navigation</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> About Us</a></li>
                    <li><a href="{{ route('plans') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Membership Plans</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Contact Support</a></li>
                    <li><a href="{{ route('blog.index') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Knowledge Hub</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Exam Portals</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('pyqs.index') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Solved NDA PYQs</a></li>
                    <li><a href="{{ route('qbank.index') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Topic Question Bank</a></li>
                    <li><a href="{{ route('mock-ssb.register') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Mock SSB Interview</a></li>
                    <li><a href="{{ route('privacy') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}"><i class="fas fa-angle-right" style="margin-right: 6px; font-size: 0.8rem; color: var(--accent-gold);"></i> Terms &amp; Conditions</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Support &amp; Contact</h4>
                <ul class="footer-links" style="color: rgba(255, 255, 255, 0.75);">
                    <li style="margin-bottom: 12px;"><i class="fas fa-envelope" style="color: var(--accent-gold); margin-right: 10px;"></i> senaprep@gmail.com</li>
                    <li style="margin-bottom: 12px;"><i class="fas fa-map-marker-alt" style="color: var(--accent-gold); margin-right: 10px;"></i> Mumbai, Maharashtra, India</li>
                </ul>
                <div style="margin-top: 20px;">
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;">
                        <i class="fab fa-google-play"></i> Download Android App
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} SenaPrep. All rights reserved.</p>
        </div>
    </div>
</footer>
