@extends('layouts.public')
@section('title','Contact Us')
@section('content')
<div style="background:linear-gradient(135deg,var(--dark),#2D1B69);padding:80px 0;text-align:center">
  <div class="container-pub">
    <h1 style="color:#fff;font-size:2.8rem;font-weight:900;margin-bottom:16px">Contact <span style="color:#A78BFA">Us</span></h1>
    <p style="color:rgba(255,255,255,.75)">We'd love to hear from you. Send us a message!</p>
  </div>
</div>
<div class="container-pub" style="padding:60px 0">
  <div class="row g-5 justify-content-center">
    <div class="col-lg-6">
      @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
      <div class="card">
        <div class="card-header"><h5>Send a Message</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('contact.submit') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Full Name *</label><div class="input-wrap"><i class="fas fa-user inp-icon"></i><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required value="{{ old('name') }}" placeholder="Your full name"></div></div>
            <div class="mb-3"><label class="form-label">Email Address *</label><div class="input-wrap"><i class="fas fa-envelope inp-icon"></i><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required value="{{ old('email') }}" placeholder="your@email.com"></div></div>
            <div class="mb-3"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="How can we help?"></div>
            <div class="mb-4"><label class="form-label">Message *</label><textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" required placeholder="Write your message here...">{{ old('message') }}</textarea></div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-paper-plane"></i> Send Message</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <h4 style="margin-bottom:24px">Get in Touch</h4>
      @foreach([['fas fa-envelope','Email','info@edulearn.com'],['fas fa-phone','Phone','+91 98765 43210'],['fas fa-map-marker-alt','Address','New Delhi, India 110001'],['fas fa-clock','Hours','Mon–Fri, 9am–6pm IST']] as [$i,$l,$v])
      <div style="display:flex;gap:14px;margin-bottom:20px">
        <div style="width:44px;height:44px;background:var(--primary-light);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0"><i class="{{ $i }}"></i></div>
        <div><div style="font-weight:600;font-size:14px">{{ $l }}</div><div style="color:var(--gray);font-size:13px">{{ $v }}</div></div>
      </div>
      @endforeach
      <div style="margin-top:28px;padding:20px;background:var(--primary-light);border-radius:var(--radius)">
        <div style="font-weight:700;color:var(--primary);margin-bottom:8px">📧 Quick Response</div>
        <div style="font-size:13px;color:var(--gray)">We typically respond within 24 hours on business days.</div>
      </div>
    </div>
  </div>
</div>
@endsection
