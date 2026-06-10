@extends('layouts.public')
@section('title', 'Privacy Policy')
@section('content')

<div style="background:linear-gradient(135deg,var(--dark) 0%,#2D1B69 100%);padding:80px 0 60px">
    <div class="container-pub">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div style="display:inline-block;background:rgba(167,139,250,0.15);border-radius:40px;padding:6px 16px;margin-bottom:20px">
                    <i class="fas fa-shield-alt" style="color:#A78BFA;margin-right:6px"></i>
                    <span style="color:#A78BFA;font-size:13px;font-weight:500">Your Privacy Matters</span>
                </div>
                <h1 style="color:#fff;font-size:3rem;font-weight:900;margin-bottom:16px">Privacy Policy</h1>
                <p style="color:rgba(255,255,255,.7);font-size:1rem">Last updated: {{ date('F d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="container-pub" style="padding:60px 0">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg" style="border-radius:24px;overflow:hidden">
                <div style="padding:48px">
                    <!-- Section 1 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#EEF2FF;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#6C3EF4">
                                <i class="fas fa-database" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Information We Collect</h3>
                        </div>
                        <p style="color:var(--gray);margin-bottom:12px">When you use EduLearn, we collect the following types of information:</p>
                        <ul style="color:var(--gray);padding-left:20px">
                            <li><strong>Account Data:</strong> Name, email address, phone number, profile picture.</li>
                            <li><strong>Learning Data:</strong> Course enrollments, lesson progress, quiz scores, certificates earned.</li>
                            <li><strong>Payment Data:</strong> Billing details, subscription status, payment history (via Stripe – we never store full card numbers).</li>
                            <li><strong>Technical Data:</strong> IP address, browser type, device information, cookies.</li>
                        </ul>
                    </div>

                    <!-- Section 2 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#F0FDF4;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#10B981">
                                <i class="fas fa-chart-line" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">How We Use Your Information</h3>
                        </div>
                        <ul style="color:var(--gray);padding-left:20px">
                            <li>To provide course access, track progress, and issue certificates.</li>
                            <li>To process payments and manage subscriptions.</li>
                            <li>To send important notifications (enrollment confirmation, payment receipts, system updates).</li>
                            <li>To improve our platform and personalize learning recommendations.</li>
                            <li>To comply with legal obligations.</li>
                        </ul>
                    </div>

                    <!-- Section 3 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#FEF2F2;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#EF4444">
                                <i class="fas fa-share-alt" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Data Sharing & Disclosure</h3>
                        </div>
                        <p style="color:var(--gray);margin-bottom:12px">We do not sell your personal data. We may share data only with:</p>
                        <ul style="color:var(--gray);padding-left:20px">
                            <li><strong>Service Providers:</strong> Stripe (payments), cloud hosting, email services.</li>
                            <li><strong>Legal Authorities:</strong> If required by law or to protect our rights.</li>
                        </ul>
                    </div>

                    <!-- Section 4 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#FFF7ED;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#F97316">
                                <i class="fas fa-user-check" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Your Rights</h3>
                        </div>
                        <p style="color:var(--gray)">You have the right to access, correct, or delete your personal data. You can also request a copy of your data. Contact us at <strong>privacy@edulearn.com</strong>.</p>
                    </div>

                    <!-- Section 5 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#F5F3FF;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#8B5CF6">
                                <i class="fas fa-cookie-bite" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Cookies</h3>
                        </div>
                        <p style="color:var(--gray)">We use cookies to remember login sessions, analyze traffic, and improve user experience. You can disable cookies in your browser settings, but some features may not work properly.</p>
                    </div>

                    <!-- Section 6 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#ECFDF5;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#059669">
                                <i class="fas fa-lock" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Data Security</h3>
                        </div>
                        <p style="color:var(--gray)">We implement industry-standard security measures (SSL encryption, hashed passwords, restricted access) to protect your data. However, no method of transmission over the internet is 100% secure.</p>
                    </div>

                    <!-- Section 7 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#FEFCE8;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#CA8A04">
                                <i class="fas fa-child" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Children's Privacy</h3>
                        </div>
                        <p style="color:var(--gray)">EduLearn is not intended for children under 13. We do not knowingly collect personal information from minors.</p>
                    </div>

                    <!-- Section 8 -->
                    <div style="margin-bottom:40px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                            <div style="width:48px;height:48px;background:#FDF2F8;border-radius:16px;display:flex;align-items:center;justify-content:center;color:#DB2777">
                                <i class="fas fa-file-alt" style="font-size:22px"></i>
                            </div>
                            <h3 style="margin:0;font-weight:800">Changes to This Policy</h3>
                        </div>
                        <p style="color:var(--gray)">We may update this privacy policy from time to time. Significant changes will be notified via email or a notice on our website.</p>
                    </div>

                    <!-- Contact -->
                    <div style="background:#F9FAFB;border-radius:20px;padding:24px;margin-top:20px">
                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                            <i class="fas fa-envelope" style="font-size:24px;color:var(--primary)"></i>
                            <div>
                                <strong>Contact Us</strong><br>
                                <span style="color:var(--gray);font-size:14px">privacy@edulearn.com</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="background:#F9FAFB;border-top:1px solid var(--gray-5);padding:20px 48px;text-align:center">
                    <p class="text-muted mb-0" style="font-size:13px">By using EduLearn, you consent to this Privacy Policy.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection