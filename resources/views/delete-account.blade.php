@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Delete Account & Data' => route('account.delete')
        ]),
        App\Helpers\SEOHelper::getOrganizationSchema()
    ];
@endphp

@section('seo')
    <x-seo 
        title="Request Account & Data Deletion | SenaPrep"
        description="Submit a request to permanently delete your SenaPrep account and all associated personal data in accordance with Google Play data safety and privacy regulations."
        keywords="SenaPrep delete account, request data deletion, delete personal data, SenaPrep account removal"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('footer_tagline')
    <div class="brand-tagline" style="margin-top: 10px; font-style: italic; color: var(--accent-gold); font-size: 0.9rem;">
        “Your Privacy & Data Rights Are Our Priority”
    </div>
@endsection

@section('content')
    <!-- Page Header Hero -->
    <section class="section-padding" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); text-align: center; margin-top: 70px; padding: 60px 0 50px;">
        <div class="container" style="max-width: 900px;">
            <div class="badge-chip badge-white" style="margin-bottom: 16px;">
                <i class="fas fa-user-shield"></i> Data Safety & Privacy Compliance
            </div>
            <h1 style="color: var(--white); font-size: 2.6rem; font-weight: 800; margin-bottom: 14px; line-height: 1.2;">
                Request Account &amp; Data Deletion
            </h1>
            <p style="color: rgba(255,255,255,0.88); font-size: 1.1rem; max-width: 700px; margin: 0 auto; line-height: 1.6;">
                Use this portal to request the permanent deletion of your SenaPrep user account and all personal and academic records associated with your registered phone number.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="section-padding" style="background: #f8fafc; padding: 60px 0;">
        <div class="container" style="max-width: 1000px;">
            
            @if(session('deletion_success'))
                <!-- Success Alert Card -->
                <div style="background: #ecfdf5; border: 2px solid #10b981; border-radius: 12px; padding: 30px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.1);">
                    <div style="display: flex; align-items: flex-start; gap: 20px;">
                        <div style="background: #10b981; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <h3 style="color: #065f46; font-size: 1.4rem; font-weight: 800; margin-bottom: 8px;">
                                Account Deletion Request Received
                            </h3>
                            <p style="color: #047857; font-size: 1rem; margin-bottom: 14px; line-height: 1.6;">
                                We have received your request to delete the SenaPrep account associated with mobile number 
                                <strong>{{ session('submitted_phone') }}</strong>.
                                @if(session('user_found') && session('user_name'))
                                    (Identified Account: <strong>{{ session('user_name') }}</strong>)
                                @endif
                            </p>
                            <div style="background: white; border: 1px dashed #059669; padding: 12px 18px; border-radius: 8px; display: inline-block; margin-bottom: 14px;">
                                <span style="font-size: 0.9rem; color: #4b5563;">Request Reference ID:</span>
                                <strong style="font-family: monospace; font-size: 1.15rem; color: #065f46; margin-left: 8px; letter-spacing: 1px;">
                                    {{ session('request_id') }}
                                </strong>
                            </div>
                            <p style="color: #4b5563; font-size: 0.92rem; margin: 0; line-height: 1.6;">
                                <i class="fas fa-clock" style="color: #10b981; margin-right: 6px;"></i>
                                <strong>Processing Timeline:</strong> Your account records and personal data will be purged within 7 to 30 days. If you submitted this request by mistake, please email us immediately at <a href="mailto:senaprep@gmail.com" style="color: #059669; font-weight: 700; text-decoration: underline;">senaprep@gmail.com</a> quoting your Reference ID.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: start;">
                
                <!-- Left Column: Form -->
                <div style="background: var(--white); border-radius: 12px; padding: 36px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(220, 38, 38, 0.1); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--primary-color); margin: 0;">Submit Deletion Form</h2>
                            <p style="font-size: 0.85rem; color: var(--text-secondary); margin: 0;">Enter your registered details below</p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div style="background: #fef2f2; border: 1px solid #f87171; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px;">
                            <ul style="margin: 0; padding-left: 18px; color: #b91c1c; font-size: 0.9rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('account.delete.submit') }}" method="POST">
                        @csrf
                        
                        <!-- Registered Phone Number -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="phone" style="font-weight: 700; font-size: 0.92rem; color: var(--primary-color); display: block; margin-bottom: 6px;">
                                Registered Mobile Number <span style="color: #dc2626;">*</span>
                            </label>
                            <div style="position: relative;">
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone') }}" 
                                    placeholder="e.g. 9876543210 or +91 9876543210" 
                                    required
                                    style="width: 100%; padding: 12px 14px 12px 42px; border-radius: 6px; border: 1.5px solid @error('phone') #dc2626 @else var(--border-color) @enderror; font-size: 0.95rem;"
                                >
                                <i class="fas fa-phone-alt" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                            </div>
                            <small style="color: var(--text-secondary); font-size: 0.8rem; display: block; margin-top: 4px;">
                                Enter the mobile number linked to your SenaPrep app account.
                            </small>
                        </div>

                        <!-- Registered Email (Optional) -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="email" style="font-weight: 700; font-size: 0.92rem; color: var(--primary-color); display: block; margin-bottom: 6px;">
                                Registered Email Address <span style="font-weight: 400; color: var(--text-secondary); font-size: 0.8rem;">(Optional)</span>
                            </label>
                            <div style="position: relative;">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    placeholder="e.g. student@gmail.com" 
                                    style="width: 100%; padding: 12px 14px 12px 42px; border-radius: 6px; border: 1.5px solid @error('email') #dc2626 @else var(--border-color) @enderror; font-size: 0.95rem;"
                                >
                                <i class="fas fa-envelope" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                            </div>
                        </div>

                        <!-- Reason for Deletion (Optional) -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="reason" style="font-weight: 700; font-size: 0.92rem; color: var(--primary-color); display: block; margin-bottom: 6px;">
                                Reason for Deletion <span style="font-weight: 400; color: var(--text-secondary); font-size: 0.8rem;">(Optional)</span>
                            </label>
                            <select 
                                id="reason" 
                                name="reason" 
                                style="width: 100%; padding: 12px 14px; border-radius: 6px; border: 1.5px solid var(--border-color); font-size: 0.95rem; background: white;"
                            >
                                <option value="">-- Select a reason (optional) --</option>
                                <option value="Completed NDA preparation" {{ old('reason') == 'Completed NDA preparation' ? 'selected' : '' }}>Completed my NDA / Defence exam preparation</option>
                                <option value="Privacy concerns" {{ old('reason') == 'Privacy concerns' ? 'selected' : '' }}>Privacy or data protection concerns</option>
                                <option value="No longer using the app" {{ old('reason') == 'No longer using the app' ? 'selected' : '' }}>No longer using the SenaPrep app</option>
                                <option value="Switching phone number" {{ old('reason') == 'Switching phone number' ? 'selected' : '' }}>Switching to a different phone number</option>
                                <option value="Other" {{ old('reason') == 'Other' ? 'selected' : '' }}>Other reason</option>
                            </select>
                        </div>

                        <!-- Acknowledgment Checkbox -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.88rem; color: var(--text-primary); line-height: 1.5;">
                                <input 
                                    type="checkbox" 
                                    name="confirm_deletion" 
                                    value="1" 
                                    required 
                                    {{ old('confirm_deletion') ? 'checked' : '' }}
                                    style="margin-top: 3px; accent-color: #dc2626; width: 17px; height: 17px; flex-shrink: 0;"
                                >
                                <span>
                                    I confirm that I want to delete my account and data. I understand that this action is permanent and cannot be undone once processed.
                                </span>
                            </label>
                            @error('confirm_deletion')
                                <small style="color: #dc2626; font-size: 0.8rem; display: block; margin-top: 4px;">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="btn btn-primary" 
                            style="width: 100%; padding: 14px 20px; font-size: 1rem; font-weight: 700; background: #dc2626; border-color: #dc2626; display: flex; align-items: center; justify-content: center; gap: 8px; border-radius: 6px; cursor: pointer;"
                        >
                            <i class="fas fa-trash-alt"></i> Submit Data Deletion Request
                        </button>
                    </form>
                </div>

                <!-- Right Column: Information & Policies -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    
                    <!-- What Gets Deleted -->
                    <div style="background: var(--white); border-radius: 12px; padding: 28px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-check-circle" style="color: #10b981;"></i> What Data Will Be Permanently Deleted?
                        </h3>
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 12px; line-height: 1.5;">
                            Upon processing your request, all personal records associated with your account will be permanently erased from our active databases:
                        </p>
                        <ul style="padding-left: 20px; margin: 0; font-size: 0.88rem; color: var(--text-primary); line-height: 1.8; list-style: disc;">
                            <li><strong>Profile &amp; Identity Data:</strong> Full name, phone number, email address, profile picture, state, and academic grade.</li>
                            <li><strong>Learning &amp; Exam Data:</strong> Mock test attempts, question bank responses, topic quiz scores, and saved question bookmarks.</li>
                            <li><strong>Performance History:</strong> Leaderboard ranks, streak statistics, and subject proficiency analytics.</li>
                            <li><strong>Device &amp; App Data:</strong> Push notification tokens, Firebase authentication tokens, and session identifiers.</li>
                        </ul>
                    </div>

                    <!-- Data Retention Policy -->
                    <div style="background: var(--white); border-radius: 12px; padding: 28px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-shield-alt" style="color: var(--primary-color);"></i> Data Retention &amp; Compliance Policy
                        </h3>
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 10px; line-height: 1.6;">
                            In compliance with applicable Indian financial and statutory regulations (including GST and tax auditing rules):
                        </p>
                        <ul style="padding-left: 20px; margin: 0; font-size: 0.88rem; color: var(--text-primary); line-height: 1.8; list-style: disc;">
                            <li><strong>Financial Transactions:</strong> Records of past purchases, invoice numbers, and payment transaction IDs may be retained for statutory audit periods as required by law.</li>
                            <li><strong>Anonymization:</strong> Any retained non-personal transactional logs are completely disconnected from your personal identity and phone number.</li>
                        </ul>
                    </div>

                    <!-- Direct Support Assistance -->
                    <div style="background: #eff6ff; border-radius: 12px; padding: 22px; border: 1px solid #bfdbfe;">
                        <h4 style="font-size: 1rem; font-weight: 700; color: #1e40af; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-headset"></i> Need Help with Your Request?
                        </h4>
                        <p style="font-size: 0.86rem; color: #1e3a8a; margin: 0; line-height: 1.5;">
                            You can also request account deletion or follow up on an existing request by writing to our data protection team directly at 
                            <a href="mailto:senaprep@gmail.com" style="color: #1d4ed8; font-weight: 700; text-decoration: underline;">senaprep@gmail.com</a>.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </section>
@endsection
