@extends('layouts.admin')
@section('title', 'Settings')
@php
use App\Models\Setting;
@endphp
@section('content')
<div class="page-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 style="font-weight:800; margin:0;">Settings</h4>
            <p style="color:var(--gray); margin:0;">Manage your site configuration and branding</p>
        </div>
        <span class="badge bg-success"><i class="fas fa-check-circle"></i> All settings are saved automatically</span>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- ===== GENERAL SETTINGS ===== -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:16px 24px;">
                        <h5 style="font-weight:700; margin:0;">
                            <i class="fas fa-globe text-primary me-2"></i> General Settings
                        </h5>
                    </div>
                    <div class="card-body" style="padding:24px;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Site Name</label>
                            <input type="text" name="site_name" class="form-control" 
                                   value="{{ Setting::get('site_name', config('app.name')) }}" 
                                   placeholder="Enter site name" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Site Tagline</label>
                            <input type="text" name="site_tagline" class="form-control" 
                                   value="{{ Setting::get('site_tagline', 'Learn Without Limits') }}" 
                                   placeholder="Enter site tagline" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Site Email</label>
                            <input type="email" name="site_email" class="form-control" 
                                   value="{{ Setting::get('site_email') }}" 
                                   placeholder="Enter site email" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="site_phone" class="form-control" 
                                   value="{{ Setting::get('site_phone') }}" 
                                   placeholder="Enter phone number" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea name="site_address" class="form-control" rows="2" 
                                      style="border-radius:10px;">{{ Setting::get('site_address') }}</textarea>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Instructor Commission (%)</label>
                            <input type="number" name="instructor_commission" class="form-control" 
                                   value="{{ Setting::get('instructor_commission', 70) }}" 
                                   min="0" max="100" style="border-radius:10px;">
                            <small class="text-muted">Percentage of course revenue that goes to instructors</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== BRANDING SETTINGS ===== -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:16px 24px;">
                        <h5 style="font-weight:700; margin:0;">
                            <i class="fas fa-paint-brush text-primary me-2"></i> Branding
                        </h5>
                    </div>
<div class="card-body" style="padding:24px;">
    <!-- Logo Section -->
    <div class="mb-3">
        <label class="form-label fw-semibold">
            <i class="fas fa-image me-1"></i> Site Logo
        </label>
        <div class="d-flex align-items-center gap-3">
            @if(\App\Models\Setting::get('logo'))
                <img src="{{ asset('storage/' . \App\Models\Setting::get('logo')) }}" 
                     alt="Logo" style="height:50px; border:1px solid #ddd; border-radius:8px; padding:4px;">
            @endif
            <input type="file" name="logo" class="form-control" accept="image/*" style="border-radius:10px;">
        </div>
        <small class="text-muted">Recommended: 200x50px (PNG, JPG, SVG)</small>
    </div>

    <!-- Favicon Section -->
    <div class="mb-3">
        <label class="form-label fw-semibold">
            <i class="fas fa-image me-1"></i> Favicon
        </label>
        <div class="d-flex align-items-center gap-3">
            @if(\App\Models\Setting::get('favicon'))
                <img src="{{ asset('storage/' . \App\Models\Setting::get('favicon')) }}" 
                     alt="Favicon" style="height:32px; border:1px solid #ddd; border-radius:4px; padding:2px;">
            @endif
            <input type="file" name="favicon" class="form-control" accept="image/*" style="border-radius:10px;">
        </div>
        <small class="text-muted">Recommended: 32x32px or 16x16px (PNG, ICO)</small>
    </div>

    <!-- Color Settings -->
    <div class="mb-3">
        <label class="form-label fw-semibold">
            <i class="fas fa-palette me-1"></i> Primary Color
        </label>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="primary_color" class="form-control" 
                   value="{{ \App\Models\Setting::get('primary_color', '#6C3EF4') }}" 
                   style="width:60px; height:40px; padding:2px; border-radius:10px; cursor:pointer;">
            <input type="text" name="primary_color_text" class="form-control" 
                   value="{{ \App\Models\Setting::get('primary_color', '#6C3EF4') }}" 
                   style="border-radius:10px; width:120px;">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">
            <i class="fas fa-palette me-1"></i> Secondary Color
        </label>
        <div class="d-flex align-items-center gap-3">
            <input type="color" name="secondary_color" class="form-control" 
                   value="{{ \App\Models\Setting::get('secondary_color', '#4A1FB8') }}" 
                   style="width:60px; height:40px; padding:2px; border-radius:10px; cursor:pointer;">
            <input type="text" name="secondary_color_text" class="form-control" 
                   value="{{ \App\Models\Setting::get('secondary_color', '#4A1FB8') }}" 
                   style="border-radius:10px; width:120px;">
        </div>
    </div>

    <!-- Footer Text -->
    <div class="mb-0">
        <label class="form-label fw-semibold">
            <i class="fas fa-font me-1"></i> Footer Text
        </label>
        <input type="text" name="footer_text" class="form-control" 
               value="{{ \App\Models\Setting::get('footer_text', '© 2026 EduLearn. All rights reserved.') }}" 
               style="border-radius:10px;">
    </div>
</div>
                </div>
            </div>

            <!-- ===== PAYMENT SETTINGS ===== -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:16px 24px;">
                        <h5 style="font-weight:700; margin:0;">
                            <i class="fas fa-credit-card text-primary me-2"></i> Payment Settings
                        </h5>
                    </div>
                    <div class="card-body" style="padding:24px;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Currency</label>
                            <select name="currency" class="form-select" style="border-radius:10px;">
                                <option value="INR" {{ Setting::get('currency', 'INR') === 'INR' ? 'selected' : '' }}>INR (₹)</option>
                                <option value="USD" {{ Setting::get('currency') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                                <option value="EUR" {{ Setting::get('currency') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                <option value="GBP" {{ Setting::get('currency') === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stripe Publishable Key</label>
                            <input type="text" name="stripe_key" class="form-control" 
                                   value="{{ Setting::get('stripe_key') }}" 
                                   placeholder="pk_test_..." style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stripe Secret Key</label>
                            <input type="password" name="stripe_secret" class="form-control" 
                                   placeholder="sk_test_..." style="border-radius:10px;">
                            @if(Setting::get('stripe_secret'))
                                <small class="text-success"><i class="fas fa-check-circle"></i> Key configured</small>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Payment Gateway</label>
                            <select name="payment_gateway" class="form-select" style="border-radius:10px;">
                                <option value="stripe" {{ Setting::get('payment_gateway', 'stripe') === 'stripe' ? 'selected' : '' }}>Stripe</option>
                                <option value="paystack" {{ Setting::get('payment_gateway') === 'paystack' ? 'selected' : '' }}>Paystack</option>
                                <option value="razorpay" {{ Setting::get('payment_gateway') === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== SOCIAL MEDIA SETTINGS ===== -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:16px 24px;">
                        <h5 style="font-weight:700; margin:0;">
                            <i class="fas fa-share-alt text-primary me-2"></i> Social Media Links
                        </h5>
                    </div>
                    <div class="card-body" style="padding:24px;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fab fa-facebook text-primary me-2"></i> Facebook</label>
                            <input type="url" name="facebook" class="form-control" 
                                   value="{{ Setting::get('facebook') }}" 
                                   placeholder="https://facebook.com/yourpage" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fab fa-twitter text-info me-2"></i> Twitter</label>
                            <input type="url" name="twitter" class="form-control" 
                                   value="{{ Setting::get('twitter') }}" 
                                   placeholder="https://twitter.com/yourpage" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fab fa-instagram text-danger me-2"></i> Instagram</label>
                            <input type="url" name="instagram" class="form-control" 
                                   value="{{ Setting::get('instagram') }}" 
                                   placeholder="https://instagram.com/yourpage" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fab fa-youtube text-danger me-2"></i> YouTube</label>
                            <input type="url" name="youtube" class="form-control" 
                                   value="{{ Setting::get('youtube') }}" 
                                   placeholder="https://youtube.com/yourchannel" style="border-radius:10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fab fa-linkedin text-primary me-2"></i> LinkedIn</label>
                            <input type="url" name="linkedin" class="form-control" 
                                   value="{{ Setting::get('linkedin') }}" 
                                   placeholder="https://linkedin.com/company/yourpage" style="border-radius:10px;">
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold"><i class="fab fa-github text-dark me-2"></i> GitHub</label>
                            <input type="url" name="github" class="form-control" 
                                   value="{{ Setting::get('github') }}" 
                                   placeholder="https://github.com/yourpage" style="border-radius:10px;">
                        </div>
                    </div>
                </div>
            </div>
<!-- ==================== FEATURES SETTINGS ==================== -->
<div class="col-12">
    <div class="card border-0 shadow-sm" style="border-radius:16px;">
        <div class="card-header bg-white" style="border-radius:16px 16px 0 0; padding:16px 24px;">
            <h5 style="font-weight:700; margin:0;">
                <i class="fas fa-toggle-on text-primary me-2"></i> Feature Settings
            </h5>
            <small class="text-muted">Enable or disable platform features</small>
        </div>
        <div class="card-body" style="padding:24px;">
            <div class="row g-4">
                
                <!-- User Registration -->
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        @php
                            $userReg = \App\Models\Setting::get('user_registration', '1');
                        @endphp
                        <input class="form-check-input" type="checkbox" name="user_registration" 
                               id="user_registration" value="1" 
                               {{ $userReg == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="user_registration">
                            <i class="fas fa-user-plus me-1 text-success"></i> User Registration
                        </label>
                        <div id="registrationStatus" style="font-size:11px; color:#999; margin-top:2px;">
                            {{ $userReg == '1' ? '🟢 Enabled' : '🔴 Disabled' }}
                        </div>
                    </div>
                </div>

                <!-- Instructor Signup -->
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        @php
                            $instructorReg = \App\Models\Setting::get('instructor_signup', '1');
                        @endphp
                        <input class="form-check-input" type="checkbox" name="instructor_signup" 
                               id="instructor_signup" value="1" 
                               {{ $instructorReg == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="instructor_signup">
                            <i class="fas fa-chalkboard-teacher me-1 text-primary"></i> Instructor Signup
                        </label>
                        <div id="instructorStatus" style="font-size:11px; color:#999; margin-top:2px;">
                            {{ $instructorReg == '1' ? '🟢 Enabled' : '🔴 Disabled' }}
                        </div>
                    </div>
                </div>

                <!-- Maintenance Mode -->
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        @php
                            $maintenanceMode = \App\Models\Setting::get('maintenance_mode', '0');
                        @endphp
                        <input class="form-check-input" type="checkbox" name="maintenance_mode" 
                               id="maintenance_mode" value="1" 
                               {{ $maintenanceMode == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold text-danger" for="maintenance_mode">
                            <i class="fas fa-tools me-1"></i> Maintenance Mode
                        </label>
                        <div id="maintenanceStatus" style="font-size:11px; color:#999; margin-top:2px;">
                            {{ $maintenanceMode == '1' ? '🔴 Enabled' : '🟢 Disabled' }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(checkbox, statusId) {
    const statusEl = document.getElementById(statusId);
    if (checkbox.checked) {
        if (checkbox.id === 'maintenance_mode') {
            statusEl.innerHTML = '🔴 Enabled';
            statusEl.style.color = '#dc3545';
        } else {
            statusEl.innerHTML = '🟢 Enabled';
            statusEl.style.color = '#28a745';
        }
    } else {
        statusEl.innerHTML = '🔴 Disabled';
        statusEl.style.color = '#dc3545';
    }
}
</script>

            <!-- ===== SAVE BUTTON ===== -->
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary btn-lg px-5" style="border-radius:12px;">
                    <i class="fas fa-save me-2"></i> Save All Settings
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg px-4 ms-2" style="border-radius:12px;">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>

        </div>
    </form>
</div>

<style>
    .form-check-input:checked {
        background-color: #6C3EF4;
        border-color: #6C3EF4;
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.06) !important;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6C3EF4;
        box-shadow: 0 0 0 3px rgba(108,62,244,0.1);
    }
</style>

@endsection