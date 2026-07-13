@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Contact Us' => route('contact')
        ])
    ];
@endphp

@section('seo')
    <x-seo 
        title="Contact Us | SenaPrep"
        description="Get in touch with SenaPrep support. Reach out to Boxinall Softech Pvt Ltd for any questions or support inquiries regarding our NDA preparation app."
        keywords="contact SenaPrep, SenaPrep email, support@senaprep.in, Boxinall Softech"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('footer_tagline')
    <div class="brand-tagline" style="margin-top: 10px; font-style: italic; color: var(--accent-gold); font-size: 0.9rem;">
        “Prepare Today, Crack Tomorrow”
    </div>
@endsection

@section('content')
    <!-- Page Header -->
    <section class="section-padding" style="background-color: var(--primary-color); color: var(--white); text-align: center; margin-top: 70px;">
        <div class="container">
            <h1 style="color: var(--white); font-size: 3rem;">Get in Touch</h1>
            <p style="color: var(--text-secondary);">Have questions? We're here to help you on your journey.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-padding">
        <div class="container">
            <div class="hero-content">
                <div class="reveal">
                    <div class="feature-card" style="margin-bottom: 20px;">
                        <h4 style="margin-bottom: 5px;"><i class="fas fa-building" style="color: var(--accent-gold); margin-right: 10px;"></i> Business Entity</h4>
                        <p>Boxinall Softech Pvt Ltd</p>
                    </div>
                    <div class="feature-card" style="margin-bottom: 20px;">
                        <h4 style="margin-bottom: 5px;"><i class="fas fa-certificate" style="color: var(--accent-gold); margin-right: 10px;"></i> Brand</h4>
                        <p>SenaPrep</p>
                    </div>
                    <div class="feature-card" style="margin-bottom: 20px;">
                        <h4 style="margin-bottom: 5px;"><i class="fas fa-envelope" style="color: var(--accent-gold); margin-right: 10px;"></i> Support Email</h4>
                        <p>support@senaprep.in</p>
                    </div>
                    <div class="feature-card" style="margin-bottom: 20px;">
                        <h4 style="margin-bottom: 5px;"><i class="fas fa-map-marker-alt" style="color: var(--accent-gold); margin-right: 10px;"></i> Registered Address</h4>
                        <p>New Delhi, India</p>
                    </div>
                </div>
                <div class="reveal">
                    <form action="#" class="contact-form reveal">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" placeholder="John Doe">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" placeholder="john@example.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" placeholder="Inquiry about Premium Plan">
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea rows="5" placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
