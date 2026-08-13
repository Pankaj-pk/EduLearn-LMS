@extends('layouts.public')
@section('title', 'Terms & Conditions')
@section('content')

<style>
    /* ===== HERO SECTION ===== */
    .terms-hero {
        background: linear-gradient(135deg, var(--dark) 0%, #2D1B69 100%);
        padding: 60px 0 40px;
        text-align: center;
    }
    .terms-hero .badge {
        display: inline-block;
        background: rgba(167,139,250,0.15);
        border-radius: 40px;
        padding: 6px 16px;
        margin-bottom: 16px;
    }
    .terms-hero .badge i {
        color: #A78BFA;
        margin-right: 6px;
    }
    .terms-hero .badge span {
        color: #A78BFA;
        font-size: 13px;
        font-weight: 500;
    }
    .terms-hero h1 {
        color: #fff;
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 12px;
    }
    .terms-hero p {
        color: rgba(255,255,255,.7);
        font-size: 1rem;
        margin-bottom: 0;
    }

    /* ===== CONTENT CARD ===== */
    .terms-card {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        background: #fff;
    }
    .terms-card .card-body {
        padding: 48px;
    }
    .terms-card .card-footer {
        background: #F9FAFB;
        border-top: 1px solid #e9ecef;
        padding: 16px 48px;
        text-align: center;
    }
    .terms-card .card-footer p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    /* ===== SECTIONS ===== */
    .terms-section {
        margin-bottom: 32px;
    }
    .terms-section:last-child {
        margin-bottom: 0;
    }
    .terms-section .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    .terms-section .section-header .number-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: 800;
        font-size: 16px;
        flex-shrink: 0;
        background: #EEF2FF;
    }
    .terms-section .section-header h4 {
        margin: 0;
        font-weight: 800;
        font-size: 1.1rem;
    }
    .terms-section p {
        color: var(--gray);
        margin-left: 52px;
        font-size: 15px;
        line-height: 1.8;
    }
    .terms-section .section-content {
        margin-left: 52px;
    }
    .terms-section ul {
        color: var(--gray);
        padding-left: 20px;
        margin-bottom: 0;
    }
    .terms-section ul li {
        margin-bottom: 8px;
        font-size: 14px;
        line-height: 1.6;
    }
    .terms-section ul li:last-child {
        margin-bottom: 0;
    }
    .terms-section ul li strong {
        color: #333;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .terms-hero { padding: 50px 0 30px; }
        .terms-hero h1 { font-size: 2.5rem; }
        .terms-card .card-body { padding: 36px; }
        .terms-card .card-footer { padding: 14px 36px; }
        .terms-section .section-header h4 { font-size: 1rem; }
    }

    @media (max-width: 768px) {
        .terms-hero { padding: 40px 0 24px; }
        .terms-hero h1 { font-size: 2rem; }
        .terms-hero p { font-size: 0.95rem; }
        
        .terms-card { border-radius: 16px; }
        .terms-card .card-body { padding: 24px; }
        .terms-card .card-footer { 
            padding: 12px 24px; 
            border-radius: 0 0 16px 16px;
        }
        
        .terms-section { margin-bottom: 24px; }
        .terms-section .section-header .number-circle { 
            width: 34px; 
            height: 34px; 
            font-size: 14px;
        }
        .terms-section .section-header h4 { 
            font-size: 0.95rem; 
        }
        .terms-section p { 
            font-size: 14px; 
            margin-left: 46px;
            line-height: 1.6;
        }
        .terms-section .section-content { 
            margin-left: 46px; 
        }
        .terms-section ul li { 
            font-size: 13px; 
        }
    }

    @media (max-width: 576px) {
        .terms-hero { padding: 30px 0 20px; }
        .terms-hero h1 { font-size: 1.6rem; }
        .terms-hero p { font-size: 0.85rem; }
        .terms-hero .badge { padding: 4px 12px; }
        .terms-hero .badge span { font-size: 11px; }
        
        .terms-card .card-body { padding: 16px; }
        .terms-card .card-footer { 
            padding: 10px 16px; 
        }
        .terms-card .card-footer p { 
            font-size: 11px; 
        }
        
        .terms-section { margin-bottom: 20px; }
        .terms-section .section-header { 
            gap: 10px; 
            margin-bottom: 10px;
        }
        .terms-section .section-header .number-circle { 
            width: 30px; 
            height: 30px; 
            font-size: 12px;
        }
        .terms-section .section-header h4 { 
            font-size: 0.85rem; 
        }
        .terms-section p { 
            font-size: 13px; 
            margin-left: 40px;
            line-height: 1.5;
        }
        .terms-section .section-content { 
            margin-left: 40px; 
        }
        .terms-section ul { 
            padding-left: 16px; 
        }
        .terms-section ul li { 
            font-size: 12px; 
            margin-bottom: 6px;
            line-height: 1.5;
        }
    }

    @media (max-width: 400px) {
        .terms-hero h1 { font-size: 1.3rem; }
        .terms-hero p { font-size: 0.8rem; }
        .terms-card .card-body { padding: 12px; }
        .terms-section .section-header h4 { font-size: 0.8rem; }
        .terms-section .section-header .number-circle { 
            width: 26px; 
            height: 26px; 
            font-size: 11px;
        }
        .terms-section p { 
            font-size: 12px; 
            margin-left: 36px;
        }
        .terms-section .section-content { 
            margin-left: 36px; 
        }
        .terms-section ul li { 
            font-size: 11px; 
        }
    }
</style>

{{-- ===== HERO SECTION ===== --}}
<div class="terms-hero">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="badge">
                    <i class="fas fa-gavel"></i>
                    <span>Legal Agreement</span>
                </div>
                <h1>Terms & Conditions</h1>
                <p>Last updated: {{ date('F d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

{{-- ===== CONTENT ===== --}}
<div class="container-pub" style="padding:40px 16px 60px; max-width:1200px; margin:0 auto;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="terms-card">
                <div class="card-body">

                    <!-- 1. Acceptance of Terms -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">1</div>
                            <h4>Acceptance of Terms</h4>
                        </div>
                        <p>By accessing or using EduLearn, you agree to be bound by these Terms & Conditions. If you do not agree, please do not use our platform.</p>
                    </div>

                    <!-- 2. Account Registration -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">2</div>
                            <h4>Account Registration</h4>
                        </div>
                        <p>You must provide accurate, complete information. You are responsible for maintaining the confidentiality of your login credentials. Notify us immediately of any unauthorized use.</p>
                    </div>

                    <!-- 3. Free Plan & Enrollment Limits -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">3</div>
                            <h4>Free Plan & Enrollment Limits</h4>
                        </div>
                        <div class="section-content">
                            <ul>
                                <li><strong>Free Plan:</strong> Users can enroll in up to <strong>2 free courses</strong> (courses marked "FREE"). No certificate is provided.</li>
                                <li>Once the limit is reached, you must upgrade to a paid plan (Basic, Pro, or Enterprise) to access more courses.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 4. Paid Subscriptions -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">4</div>
                            <h4>Paid Subscriptions</h4>
                        </div>
                        <div class="section-content">
                            <ul>
                                <li><strong>Basic / Pro / Enterprise:</strong> Unlimited course access, certificates included, additional features as listed.</li>
                                <li>Subscription fees are billed in advance (monthly/yearly as per plan).</li>
                                <li>You can cancel anytime from your dashboard – no further charges will be made.</li>
                                <li><strong>Refund Policy:</strong> 30-day money-back guarantee for first-time subscription. After 30 days, no refunds for partial months.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 5. Course Access & Certificates -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">5</div>
                            <h4>Course Access & Certificates</h4>
                        </div>
                        <div class="section-content">
                            <ul>
                                <li>Course access is for your personal, non-commercial use only.</li>
                                <li>Certificates are issued only upon completing 100% of course lessons and quizzes.</li>
                                <li><strong>Certificates are available only to paid plan (Basic/Pro/Enterprise) users.</strong></li>
                                <li>We reserve the right to revoke certificates in case of academic dishonesty.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 6. Payments & Fees -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">6</div>
                            <h4>Payments & Fees</h4>
                        </div>
                        <p>All prices are in Indian Rupees (INR). Taxes (GST) may apply. Payments are processed securely via Stripe. We do not store your full card details.</p>
                    </div>

                    <!-- 7. Cancellation & Termination -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">7</div>
                            <h4>Cancellation & Termination</h4>
                        </div>
                        <div class="section-content">
                            <ul>
                                <li>You may cancel your subscription anytime via your account settings.</li>
                                <li>We may suspend or terminate your account for violating these terms (e.g., sharing login credentials, reselling courses).</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 8. Intellectual Property -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">8</div>
                            <h4>Intellectual Property</h4>
                        </div>
                        <p>All course content, videos, quizzes, and materials are owned by EduLearn or its instructors. You may not copy, distribute, or create derivative works without permission.</p>
                    </div>

                    <!-- 9. Disclaimer of Warranties -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">9</div>
                            <h4>Disclaimer of Warranties</h4>
                        </div>
                        <p>The platform and courses are provided "as is". We do not guarantee that the content will be error-free or that you will achieve any specific outcome.</p>
                    </div>

                    <!-- 10. Limitation of Liability -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">10</div>
                            <h4>Limitation of Liability</h4>
                        </div>
                        <p>To the maximum extent permitted by law, EduLearn shall not be liable for any indirect, incidental, or consequential damages arising from your use of the platform.</p>
                    </div>

                    <!-- 11. Modifications to Terms -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">11</div>
                            <h4>Modifications to Terms</h4>
                        </div>
                        <p>We may update these Terms from time to time. Continued use of the platform after changes constitutes acceptance.</p>
                    </div>

                    <!-- 12. Governing Law -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">12</div>
                            <h4>Governing Law</h4>
                        </div>
                        <p>These Terms shall be governed by the laws of India, and any disputes shall be subject to the exclusive jurisdiction of courts in New Delhi.</p>
                    </div>

                    <!-- 13. Contact Information -->
                    <div class="terms-section">
                        <div class="section-header">
                            <div class="number-circle">13</div>
                            <h4>Contact Information</h4>
                        </div>
                        <p>For questions about these Terms, contact us at: <strong>legal@edulearn.com</strong></p>
                    </div>

                </div>
                <div class="card-footer">
                    <p>Thank you for being part of EduLearn's learning community.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection