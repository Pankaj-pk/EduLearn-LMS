@extends('layouts.admin')
@section('title','Settings')
@section('content')
<div class="page-content">
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card mb-4">
          <div class="card-header"><h5><i class="fas fa-globe text-primary me-2"></i>General</h5></div>
          <div class="card-body">
            <div class="mb-3"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="{{ $settings->get('site_name')?->value ?? '' }}"></div>
            <div class="mb-3"><label class="form-label">Site Email</label><input type="email" name="site_email" class="form-control" value="{{ $settings->get('site_email')?->value ?? '' }}"></div>
            <div class="mb-3"><label class="form-label">Phone Number</label><input type="text" name="site_phone" class="form-control" value="{{ $settings->get('site_phone')?->value ?? '' }}"></div>
            <div class="mb-3"><label class="form-label">Instructor Commission (%)</label><input type="number" name="instructor_commission" class="form-control" value="{{ $settings->get('instructor_commission')?->value ?? 70 }}" min="0" max="100"></div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card mb-4">
          <div class="card-header"><h5><i class="fas fa-credit-card text-primary me-2"></i>Payment</h5></div>
          <div class="card-body">
            <div class="mb-3"><label class="form-label">Currency</label><select name="currency" class="form-select"><option value="INR" {{ ($settings->get('currency')?->value??'INR')==='INR'?'selected':'' }}>INR (₹)</option><option value="USD" {{ ($settings->get('currency')?->value??'')==='USD'?'selected':'' }}>USD ($)</option></select></div>
            <div class="mb-3"><label class="form-label">Stripe Publishable Key</label><input type="text" name="stripe_key" class="form-control" value="{{ $settings->get('stripe_key')?->value ?? '' }}" placeholder="pk_..."></div>
            <div class="mb-3"><label class="form-label">Stripe Secret Key</label><input type="password" name="stripe_secret" class="form-control" placeholder="sk_..."></div>
          </div>
        </div>
      </div>
      <div class="col-12"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Save All Settings</button></div>
    </div>
  </form>
</div>
@endsection
