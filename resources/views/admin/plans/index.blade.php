@extends('layouts.admin')
@section('title','Subscription Plans')
@section('content')
<div class="page-content">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><h5>{{ isset($plan)?'Edit':'Add' }} Plan</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ isset($plan)?route('admin.plans.update',$plan->id):route('admin.plans.store') }}">
            @csrf @if(isset($plan)) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Plan Name *</label><input type="text" name="name" class="form-control" value="{{ $plan->name??'' }}" required></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ $plan->description??'' }}</textarea></div>
            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label">Price (₹) *</label><input type="number" name="price" class="form-control" step="0.01" value="{{ $plan->price??'' }}" required></div>
              <div class="col-6"><label class="form-label">Duration (days)</label><input type="number" name="duration_days" class="form-control" value="{{ $plan->duration_days??30 }}" placeholder="0=Lifetime"><div class="form-text">0 = Lifetime</div></div>
            </div>
            <div class="mb-3"><label class="form-label">Features (one per line)</label><textarea name="features" class="form-control" rows="5" placeholder="Unlimited Courses&#10;HD Quality">{{ isset($plan) && $plan->features ? implode("\n", $plan->features) : '' }}</textarea></div>
            <div style="display:flex;gap:16px;margin-bottom:16px">
              <label style="display:flex;align-items:center;gap:6px;cursor:pointer"><input type="checkbox" name="is_popular" value="1" {{ isset($plan)&&$plan->is_popular?'checked':'' }}> Popular</label>
              <label style="display:flex;align-items:center;gap:6px;cursor:pointer"><input type="checkbox" name="is_active" value="1" {{ !isset($plan)||$plan->is_active?'checked':'' }}> Active</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Plan</button>
            @if(isset($plan))<a href="{{ route('admin.plans.index') }}" class="btn btn-light btn-block mt-2">Cancel</a>@endif
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="row g-3">
        @foreach($plans as $p)
        <div class="col-md-6">
          <div class="card" style="{{ $p->is_popular?'border:2px solid var(--primary)':'' }}">
            @if($p->is_popular)<div style="background:var(--primary);color:#fff;text-align:center;padding:6px;font-size:11px;font-weight:700">⭐ POPULAR</div>@endif
            <div class="card-body">
              <h5>{{ $p->name }}</h5>
              <div style="font-size:2rem;font-weight:900;color:var(--primary);margin:8px 0">₹{{ number_format($p->price,0) }}</div>
              <div style="font-size:12px;color:var(--gray);margin-bottom:10px">{{ $p->duration_label }}</div>
              @foreach(array_slice($p->features??[],0,4) as $f)
              <div style="font-size:12px;display:flex;gap:6px;margin-bottom:4px"><i class="fas fa-check" style="color:var(--success);margin-top:2px"></i>{{ $f }}</div>
              @endforeach
              <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center;padding-top:10px;border-top:1px solid var(--gray-5)">
                <span style="font-size:12px;color:var(--gray)">{{ $p->subscriptions_count }} active</span>
                <span class="badge badge-{{ $p->is_active?'success':'secondary' }}">{{ $p->is_active?'Active':'Inactive' }}</span>
              </div>
            </div>
            <div class="card-footer d-flex gap-2">
              <a href="{{ route('admin.plans.edit',$p->id) }}" class="btn btn-sm btn-light flex-fill"><i class="fas fa-edit"></i> Edit</a>
              <form action="{{ route('admin.plans.destroy',$p->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')
                <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this plan?"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
