@extends('layouts.instructor')
@section('title','Profile')
@section('content')
<div class="page-content">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card" style="text-align:center;padding:28px 20px">
        <img src="{{ auth()->user()->avatar_url }}" id="aPrev" style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:4px solid var(--primary-light);margin:0 auto 14px">
        <h5>{{ auth()->user()->name }}</h5>
        <div style="color:var(--gray);font-size:13px">{{ auth()->user()->email }}</div>
        <span class="badge badge-primary mt-2">Instructor</span>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header"><h5>Profile Information</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('instructor.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 mb-3">
              <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required></div>
              <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}"></div>
            </div>
            <div class="mb-3"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="4" placeholder="Tell students about your expertise...">{{ auth()->user()->bio }}</textarea></div>
            <div class="mb-3"><label class="form-label">Avatar</label><input type="file" name="avatar" accept="image/*" class="form-control" onchange="pv(this)"></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
          </form>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h5>Change Password</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('instructor.profile.update') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Current Password</label><div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="current_password" class="form-control" id="cp1"><span class="inp-icon-r toggle-pw" data-target="#cp1"><i class="fas fa-eye"></i></span></div></div>
            <div class="row g-3 mb-3">
              <div class="col-6"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" minlength="8"></div>
              <div class="col-6"><label class="form-label">Confirm</label><input type="password" name="new_password_confirmation" class="form-control"></div>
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
