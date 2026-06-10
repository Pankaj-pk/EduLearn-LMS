@extends('layouts.public')
@section('title', 'Terms & Conditions')
@section('content')

<div style="background:linear-gradient(135deg,var(--dark) 0%,#2D1B69 100%);padding:80px 0 60px">
    <div class="container-pub">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div style="display:inline-block;background:rgba(167,139,250,0.15);border-radius:40px;padding:6px 16px;margin-bottom:20px">
                    <i class="fas fa-gavel" style="color:#A78BFA;margin-right:6px"></i>
                    <span style="color:#A78BFA;font-size:13px;font-weight:500">Legal Agreement</span>
                </div>
                <h1 style="color:#fff;font-size:3rem;font-weight:900;margin-bottom:16px">Terms & Conditions</h1>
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
                    <!-- 1. Acceptance -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">1</div>
                            <h4 style="margin:0;font-weight:800">Acceptance of Terms</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">By accessing or using EduLearn, you agree to be bound by these Terms & Conditions. If you do not agree, please do not use our platform.</p>
                    </div>

                    <!-- 2. Account Registration -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">2</div>
                            <h4 style="margin:0;font-weight:800">Account Registration</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">You must provide accurate, complete information. You are responsible for maintaining the confidentiality of your login credentials. Notify us immediately of any unauthorized use.</p>
                    </div>

                    <!-- 3. Free Plan & Enrollment Limits -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">3</div>
                            <h4 style="margin:0;font-weight:800">Free Plan & Enrollment Limits</h4>
                        </div>
                        <div style="margin-left:52px">
                            <ul style="color:var(--gray);padding-left:20px">
                                <li><strong>Free Plan:</strong> Users can enroll in up to <strong>2 free courses</strong> (courses marked "FREE"). No certificate is provided.</li>
                                <li>Once the limit is reached, you must upgrade to a paid plan (Basic, Pro, or Enterprise) to access more courses.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 4. Paid Subscriptions -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">4</div>
                            <h4 style="margin:0;font-weight:800">Paid Subscriptions</h4>
                        </div>
                        <div style="margin-left:52px">
                            <ul style="color:var(--gray);padding-left:20px">
                                <li><strong>Basic / Pro / Enterprise:</strong> Unlimited course access, certificates included, additional features as listed.</li>
                                <li>Subscription fees are billed in advance (monthly/yearly as per plan).</li>
                                <li>You can cancel anytime from your dashboard – no further charges will be made.</li>
                                <li><strong>Refund Policy:</strong> 30-day money-back guarantee for first-time subscription. After 30 days, no refunds for partial months.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 5. Course Access & Certificates -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">5</div>
                            <h4 style="margin:0;font-weight:800">Course Access & Certificates</h4>
                        </div>
                        <div style="margin-left:52px">
                            <ul style="color:var(--gray);padding-left:20px">
                                <li>Course access is for your personal, non-commercial use only.</li>
                                <li>Certificates are issued only upon completing 100% of course lessons and quizzes.</li>
                                <li><strong>Certificates are available only to paid plan (Basic/Pro/Enterprise) users.</strong></li>
                                <li>We reserve the right to revoke certificates in case of academic dishonesty.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 6. Payments & Fees -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">6</div>
                            <h4 style="margin:0;font-weight:800">Payments & Fees</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">All prices are in Indian Rupees (INR). Taxes (GST) may apply. Payments are processed securely via Stripe. We do not store your full card details.</p>
                    </div>

                    <!-- 7. Cancellation & Termination -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">7</div>
                            <h4 style="margin:0;font-weight:800">Cancellation & Termination</h4>
                        </div>
                        <div style="margin-left:52px">
                            <ul style="color:var(--gray);padding-left:20px">
                                <li>You may cancel your subscription anytime via your account settings.</li>
                                <li>We may suspend or terminate your account for violating these terms (e.g., sharing login credentials, reselling courses).</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 8. Intellectual Property -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">8</div>
                            <h4 style="margin:0;font-weight:800">Intellectual Property</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">All course content, videos, quizzes, and materials are owned by EduLearn or its instructors. You may not copy, distribute, or create derivative works without permission.</p>
                    </div>

                    <!-- 9. Disclaimer of Warranties -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">9</div>
                            <h4 style="margin:0;font-weight:800">Disclaimer of Warranties</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">The platform and courses are provided "as is". We do not guarantee that the content will be error-free or that you will achieve any specific outcome.</p>
                    </div>

                    <!-- 10. Limitation of Liability -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">10</div>
                            <h4 style="margin:0;font-weight:800">Limitation of Liability</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">To the maximum extent permitted by law, EduLearn shall not be liable for any indirect, incidental, or consequential damages arising from your use of the platform.</p>
                    </div>

                    <!-- 11. Modifications to Terms -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">11</div>
                            <h4 style="margin:0;font-weight:800">Modifications to Terms</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">We may update these Terms from time to time. Continued use of the platform after changes constitutes acceptance.</p>
                    </div>

                    <!-- 12. Governing Law -->
                    <div style="margin-bottom:32px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">12</div>
                            <h4 style="margin:0;font-weight:800">Governing Law</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">These Terms shall be governed by the laws of India, and any disputes shall be subject to the exclusive jurisdiction of courts in New Delhi.</p>
                    </div>

                    <!-- 13. Contact Information -->
                    <div style="margin-bottom:10px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div class="bg-primary-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800">13</div>
                            <h4 style="margin:0;font-weight:800">Contact Information</h4>
                        </div>
                        <p style="color:var(--gray);margin-left:52px">For questions about these Terms, contact us at: <strong>legal@edulearn.com</strong></p>
                    </div>
                </div>

                <!-- Footer note -->
                <div style="background:#F9FAFB;border-top:1px solid var(--gray-5);padding:20px 48px;text-align:center">
                    <p class="text-muted mb-0" style="font-size:13px">Thank you for being part of EduLearn's learning community.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection