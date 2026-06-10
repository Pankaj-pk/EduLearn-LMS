@extends('layouts.public')
@section('title','Pricing')
@section('content')
<div style="background:linear-gradient(135deg,var(--dark),#2D1B69);padding:80px 0;text-align:center">
  <div class="container-pub">
    <h1 style="color:#fff;font-size:2.8rem;font-weight:900;margin-bottom:16px">Simple <span style="color:#A78BFA">Pricing</span></h1>
    <p style="color:rgba(255,255,255,.75)">Choose a plan. Cancel anytime.</p>
  </div>
</div>
<div class="container-pub" style="padding:60px 0">
  <div class="row g-4 justify-content-center">
    @foreach($plans as $p)
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 {{ $p->is_popular ? 'border-primary' : '' }}" style="{{ $p->is_popular ? 'border-width:2px;transform:scale(1.03);box-shadow:var(--shadow-lg)' : '' }};border-radius:20px;overflow:hidden">
        @if($p->is_popular)<div style="background:var(--primary);color:#fff;text-align:center;padding:8px;font-size:12px;font-weight:700">⭐ MOST POPULAR</div>@endif
        <div class="card-body" style="padding:28px;flex:1">
          <h4>{{ $p->name }}</h4>
          <div style="font-size:2.4rem;font-weight:900;color:var(--primary);margin:12px 0;line-height:1">₹{{ number_format($p->price,0) }}</div>
          <div style="font-size:13px;color:var(--gray);margin-bottom:20px">{{ $p->duration_label }}</div>
          @foreach($p->features??[] as $f)
          <div style="display:flex;gap:8px;font-size:13.5px;margin-bottom:10px"><i class="fas fa-check-circle" style="color:var(--success);flex-shrink:0;margin-top:2px"></i>{{ $f }}</div>
          @endforeach
        </div>
        <div style="padding:20px 28px"><a href="{{ route('register') }}" class="btn btn-{{ $p->is_popular?'primary':'outline-primary' }} btn-block btn-lg">Get Started</a></div>
      </div>
    </div>
    @endforeach
  </div>
  <div style="text-align:center;margin-top:40px;padding:24px;background:var(--gray-6);border-radius:var(--radius-xl)">
    <h5 style="margin-bottom:8px">🔒 Secure Payment · Instant Access · Cancel Anytime</h5>
    <p style="color:var(--gray);margin:0">All plans include a 30-day money-back guarantee.</p>
  </div>
</div>
@endsection
