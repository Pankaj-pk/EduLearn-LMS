@extends('layouts.public')
@section('title', 'Privacy Policy')
@section('content')

<style>
    /* ===== HERO SECTION ===== */
    .privacy-hero {
        background: linear-gradient(135deg, var(--dark) 0%, #2D1B69 100%);
        padding: 60px 0 40px;
        text-align: center;
    }
    .privacy-hero .badge {
        display: inline-block;
        background: rgba(167,139,250,0.15);
        border-radius: 40px;
        padding: 6px 16px;
        margin-bottom: 16px;
    }
    .privacy-hero .badge i {
        color: #A78BFA;
        margin-right: 6px;
    }
    .privacy-hero .badge span {
        color: #A78BFA;
        font-size: 13px;
        font-weight: 500;
    }
    .privacy-hero h1 {
        color: #fff;
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 12px;
    }
    .privacy-hero p {
        color: rgba(255,255,255,.7);
        font-size: 1rem;
        margin-bottom: 0;
    }

    /* ===== CONTENT CARD ===== */
    .privacy-card {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        background: #fff;
    }
    .privacy-card .card-body {
        padding: 48px;
    }
    .privacy-card .card-footer {
        background: #F9FAFB;
        border-top: 1px solid #e9ecef;
        padding: 16px 48px;
        text-align: center;
    }
    .privacy-card .card-footer p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    /* ===== SECTIONS ===== */
    .privacy-section {
        margin-bottom: 40px;
    }
    .privacy-section:last-child {
        margin-bottom: 0;
    }
    .privacy-section .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .privacy-section .section-header .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .privacy-section .section-header .icon-box i {
        font-size: 22px;
    }
    .privacy-section .section-header h3 {
        margin: 0;
        font-weight: 800;
        font-size: 1.3rem;
    }
    .privacy-section p {
        color: var(--gray);
        margin-bottom: 12px;
        font-size: 15px;
        line-height: 1.8;
    }
    .privacy-section ul {
        color: var(--gray);
        padding-left: 20px;
        margin-bottom: 0;
    }
    .privacy-section ul li {
        margin-bottom: 8px;
        font-size: 14px;
        line-height: 1.6;
    }
    .privacy-section ul li:last-child {
        margin-bottom: 0;
    }
    .privacy-section ul li strong {
        color: #333;
    }

    /* ===== CONTACT BOX ===== */
    .contact-box {
        background: #F9FAFB;
        border-radius: 20px;
        padding: 24px;
        margin-top: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .contact-box i {
        font-size: 24px;
        color: var(--primary);
    }
    .contact-box strong {
        display: block;
        font-size: 14px;
    }
    .contact-box span {
        color: var(--gray);
        font-size: 14px;
    }

    /* ===== ICON COLORS ===== */
    .icon-purple { background: #EEF2FF; color: #6C3EF4; }
    .icon-green { background: #F0FDF4; color: #10B981; }
    .icon-red { background: #FEF2F2; color: #EF4444; }
    .icon-orange { background: #FFF7ED; color: #F97316; }
    .icon-violet { background: #F5F3FF; color: #8B5CF6; }
    .icon-emerald { background: #ECFDF5; color: #059669; }
    .icon-yellow { background: #FEFCE8; color: #CA8A04; }
    .icon-pink { background: #FDF2F8; color: #DB2777; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .privacy-hero { padding: 50px 0 30px; }
        .privacy-hero h1 { font-size: 2.5rem; }
        .privacy-card .card-body { padding: 36px; }
        .privacy-card .card-footer { padding: 14px 36px; }
        .privacy-section .section-header h3 { font-size: 1.2rem; }
    }

    @media (max-width: 768px) {
        .privacy-hero { padding: 40px 0 24px; }
        .privacy-hero h1 { font-size: 2rem; }
        .privacy-hero p { font-size: 0.95rem; }
        
        .privacy-card { border-radius: 16px; }
        .privacy-card .card-body { padding: 24px; }
        .privacy-card .card-footer { 
            padding: 12px 24px; 
            border-radius: 0 0 16px 16px;
        }
        
        .privacy-section { margin-bottom: 30px; }
        .privacy-section .section-header .icon-box { 
            width: 40px; 
            height: 40px; 
        }
        .privacy-section .section-header .icon-box i { 
            font-size: 18px; 
        }
        .privacy-section .section-header h3 { 
            font-size: 1.1rem; 
        }
        .privacy-section p { 
            font-size: 14px; 
        }
        .privacy-section ul li { 
            font-size: 13px; 
        }
        
        .contact-box { 
            padding: 16px 20px; 
            border-radius: 16px;
        }
        .contact-box i { font-size: 20px; }
        .contact-box strong { font-size: 13px; }
        .contact-box span { font-size: 13px; }
    }

    @media (max-width: 576px) {
        .privacy-hero { padding: 30px 0 20px; }
        .privacy-hero h1 { font-size: 1.6rem; }
        .privacy-hero p { font-size: 0.85rem; }
        .privacy-hero .badge { padding: 4px 12px; }
        .privacy-hero .badge span { font-size: 11px; }
        
        .privacy-card .card-body { padding: 16px; }
        .privacy-card .card-footer { 
            padding: 10px 16px; 
        }
        .privacy-card .card-footer p { 
            font-size: 11px; 
        }
        
        .privacy-section { margin-bottom: 24px; }
        .privacy-section .section-header { 
            gap: 10px; 
            margin-bottom: 12px;
        }
        .privacy-section .section-header .icon-box { 
            width: 36px; 
            height: 36px; 
            border-radius: 12px;
        }
        .privacy-section .section-header .icon-box i { 
            font-size: 16px; 
        }
        .privacy-section .section-header h3 { 
            font-size: 1rem; 
        }
        .privacy-section p { 
            font-size: 13px; 
            line-height: 1.6;
            margin-bottom: 8px;
        }
        .privacy-section ul { 
            padding-left: 16px; 
        }
        .privacy-section ul li { 
            font-size: 12px; 
            margin-bottom: 6px;
            line-height: 1.5;
        }
        
        .contact-box { 
            padding: 14px 16px; 
            border-radius: 14px;
            gap: 10px;
        }
        .contact-box i { font-size: 18px; }
        .contact-box strong { font-size: 12px; }
        .contact-box span { font-size: 12px; }
    }

    @media (max-width: 400px) {
        .privacy-hero h1 { font-size: 1.3rem; }
        .privacy-hero p { font-size: 0.8rem; }
        .privacy-card .card-body { padding: 12px; }
        .privacy-section .section-header h3 { font-size: 0.9rem; }
        .privacy-section p { font-size: 12px; }
        .privacy-section ul li { font-size: 11px; }
    }
</style>

{{-- ===== HERO SECTION ===== --}}
<div class="privacy-hero">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Your Privacy Matters</span>
                </div>
                <h1>Privacy Policy</h1>
                <p>Last updated: {{ date('F d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

{{-- ===== CONTENT ===== --}}
<div class="container-pub" style="padding:40px 16px 60px; max-width:1200px; margin:0 auto;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="privacy-card">
                <div class="card-body">

                    <!-- Section 1: Information We Collect -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-purple">
                                <i class="fas fa-database"></i>
                            </div>
                            <h3>Information We Collect</h3>
                        </div>
                        <p>When you use EduLearn, we collect the following types of information:</p>
                        <ul>
                            <li><strong>Account Data:</strong> Name, email address, phone number, profile picture.</li>
                            <li><strong>Learning Data:</strong> Course enrollments, lesson progress, quiz scores, certificates earned.</li>
                            <li><strong>Payment Data:</strong> Billing details, subscription status, payment history (via Stripe – we never store full card numbers).</li>
                            <li><strong>Technical Data:</strong> IP address, browser type, device information, cookies.</li>
                        </ul>
                    </div>

                    <!-- Section 2: How We Use Your Information -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-green">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>How We Use Your Information</h3>
                        </div>
                        <ul>
                            <li>To provide course access, track progress, and issue certificates.</li>
                            <li>To process payments and manage subscriptions.</li>
                            <li>To send important notifications (enrollment confirmation, payment receipts, system updates).</li>
                            <li>To improve our platform and personalize learning recommendations.</li>
                            <li>To comply with legal obligations.</li>
                        </ul>
                    </div>

                    <!-- Section 3: Data Sharing & Disclosure -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-red">
                                <i class="fas fa-share-alt"></i>
                            </div>
                            <h3>Data Sharing & Disclosure</h3>
                        </div>
                        <p>We do not sell your personal data. We may share data only with:</p>
                        <ul>
                            <li><strong>Service Providers:</strong> Stripe (payments), cloud hosting, email services.</li>
                            <li><strong>Legal Authorities:</strong> If required by law or to protect our rights.</li>
                        </ul>
                    </div>

                    <!-- Section 4: Your Rights -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-orange">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h3>Your Rights</h3>
                        </div>
                        <p>You have the right to access, correct, or delete your personal data. You can also request a copy of your data. Contact us at <strong>privacy@edulearn.com</strong>.</p>
                    </div>

                    <!-- Section 5: Cookies -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-violet">
                                <i class="fas fa-cookie-bite"></i>
                            </div>
                            <h3>Cookies</h3>
                        </div>
                        <p>We use cookies to remember login sessions, analyze traffic, and improve user experience. You can disable cookies in your browser settings, but some features may not work properly.</p>
                    </div>

                    <!-- Section 6: Data Security -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-emerald">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h3>Data Security</h3>
                        </div>
                        <p>We implement industry-standard security measures (SSL encryption, hashed passwords, restricted access) to protect your data. However, no method of transmission over the internet is 100% secure.</p>
                    </div>

                    <!-- Section 7: Children's Privacy -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-yellow">
                                <i class="fas fa-child"></i>
                            </div>
                            <h3>Children's Privacy</h3>
                        </div>
                        <p>EduLearn is not intended for children under 13. We do not knowingly collect personal information from minors.</p>
                    </div>

                    <!-- Section 8: Changes to This Policy -->
                    <div class="privacy-section">
                        <div class="section-header">
                            <div class="icon-box icon-pink">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h3>Changes to This Policy</h3>
                        </div>
                        <p>We may update this privacy policy from time to time. Significant changes will be notified via email or a notice on our website.</p>
                    </div>

                    <!-- Contact Box -->
                    <div class="contact-box">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Contact Us</strong>
                            <span>privacy@edulearn.com</span>
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <p>By using EduLearn, you consent to this Privacy Policy.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection