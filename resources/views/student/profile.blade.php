@extends('layouts.student')
@section('title','My Profile')
@section('content')
<div class="page-content">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card" style="text-align:center;padding:28px 20px">
        <div style="position:relative;display:inline-block;margin:0 auto 14px">
          <img src="{{ auth()->user()->avatar_url }}" id="aPrev" style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:4px solid var(--primary-light)">
          <label for="aInput" style="position:absolute;bottom:0;right:0;width:28px;height:28px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#fff;font-size:11px"><i class="fas fa-camera"></i></label>
        </div>
        <h5>{{ auth()->user()->name }}</h5>
        <div style="color:var(--gray);font-size:13px;margin-bottom:8px">{{ auth()->user()->email }}</div>
        <span class="badge badge-primary">Student</span>
        @php $u = auth()->user() @endphp
        <div style="display:flex;gap:24px;justify-content:center;padding:14px 0;margin-top:14px;border-top:1px solid var(--gray-4)">
          <div style="text-align:center"><div style="font-size:1.4rem;font-weight:800;color:var(--primary)">{{ $u->enrollments()->count() }}</div><div style="font-size:11px;color:var(--gray)">Courses</div></div>
          <div style="text-align:center"><div style="font-size:1.4rem;font-weight:800;color:var(--success)">{{ $u->certificates()->count() }}</div><div style="font-size:11px;color:var(--gray)">Certs</div></div>
        </div>
        <div style="font-size:12px;color:var(--gray-2)">Member since {{ $u->created_at->format('M Y') }}</div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header"><h5><i class="fas fa-user text-primary me-2"></i>Personal Information</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" id="aInput" name="avatar" accept="image/*" style="display:none" onchange="pv(this)">
            <div class="row g-3 mb-3">
              <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required></div>
              <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}"></div>
            </div>
            <div class="mb-3"><label class="form-label">Email <span class="badge badge-secondary">Read only</span></label><input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled></div>
            <div class="mb-3"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3" placeholder="Tell us about yourself...">{{ auth()->user()->bio }}</textarea></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
          </form>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h5><i class="fas fa-lock text-primary me-2"></i>Change Password</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('student.profile.update') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Current Password</label><div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="current_password" id="cp1" class="form-control"><span class="inp-icon-r toggle-pw" data-target="#cp1"><i class="fas fa-eye"></i></span></div></div>
            <div class="row g-3 mb-4">
              <div class="col-6"><label class="form-label">New Password</label><div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="new_password" id="cp2" class="form-control" minlength="8"><span class="inp-icon-r toggle-pw" data-target="#cp2"><i class="fas fa-eye"></i></span></div></div>
              <div class="col-6"><label class="form-label">Confirm</label><input type="password" name="new_password_confirmation" class="form-control" minlength="8"></div>
            </div>
            <button type="submit" class="btn btn-danger"><i class="fas fa-key"></i> Update Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>function pv(i){if(i.files[0]){const r=new FileReader();r.onload=e=>document.getElementById('aPrev').src=e.target.result;r.readAsDataURL(i.files[0]);}}</script>
@endsection
