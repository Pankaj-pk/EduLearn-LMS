@extends('layouts.instructor')
@section('title','Add New Course')
@section('content') 
<div class="page-content">
  <form method="POST" action="{{ route('instructor.courses.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-header"><h5><i class="fas fa-info-circle text-primary me-2"></i>Course Information</h5></div>
          <div class="card-body">
            <div class="mb-3"><label class="form-label">Course Title *</label><input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required placeholder="e.g. Complete Web Development Bootcamp"></div>
            <div class="mb-3"><label class="form-label">Short Description</label><input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}" placeholder="One-line description shown in cards"></div>
            <div class="mb-3"><label class="form-label">Full Description *</label><textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="6" required placeholder="Detailed description...">{{ old('description') }}</textarea></div>
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">Category *</label><select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required><option value="">Select...</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
              <div class="col-md-4"><label class="form-label">Level</label><select name="level" class="form-select">@foreach(['beginner','intermediate','advanced','all'] as $l)<option value="{{ $l }}" {{ old('level','beginner')===$l?'selected':'' }}>{{ ucfirst($l) }}</option>@endforeach</select></div>
              <div class="col-md-4"><label class="form-label">Language</label><input type="text" name="language" class="form-control" value="{{ old('language','English') }}"></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h5>Requirements & Learning Outcomes</h5></div>
          <div class="card-body">
            <div class="mb-3"><label class="form-label">Requirements <span class="text-muted">(one per line)</span></label><textarea name="requirements" class="form-control" rows="4" placeholder="Basic HTML knowledge&#10;Computer with internet">{{ old('requirements') }}</textarea></div>
            <div class="mb-0"><label class="form-label">What Students Will Learn <span class="text-muted">(one per line)</span></label><textarea name="what_you_learn" class="form-control" rows="4" placeholder="Build responsive websites&#10;Master JavaScript">{{ old('what_you_learn') }}</textarea></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-header"><h5>Thumbnail</h5></div>
          <div class="card-body">
            <div style="width:100%;height:150px;background:var(--gray-5);border-radius:var(--radius-sm);border:2px dashed var(--gray-3);display:flex;align-items:center;justify-content:center;margin-bottom:12px;overflow:hidden">
              <img id="thumbPrev" src="" style="width:100%;height:100%;object-fit:cover;display:none">
              <div id="thumbPlaceholder" style="text-align:center;color:var(--gray)"><i class="fas fa-image" style="font-size:28px;display:block;margin-bottom:8px;color:var(--gray-3)"></i><div style="font-size:12px">Course thumbnail</div></div>
            </div>
            <input type="file" name="thumbnail" accept="image/*" class="form-control" onchange="prevThumb(this)">
            <div class="form-text">Recommended: 1280×720px</div>
          </div>
        </div>
        <div class="card mb-4">
          <div class="card-header"><h5>Pricing</h5></div>
          <div class="card-body">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:12px;background:var(--success-light);border-radius:var(--radius-sm);margin-bottom:14px">
              <input type="checkbox" name="is_free" id="isFree" onchange="togglePricing(this)">
              <div><div style="font-weight:700;color:var(--success)">Make this course FREE</div><div style="font-size:12px;color:var(--gray)">Open enrollment for all</div></div>
            </label>
            <div id="priceFields">
              <div class="mb-2"><label class="form-label">Price (₹)</label><div class="input-wrap"><i class="fas fa-rupee-sign inp-icon"></i><input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price',0) }}"></div></div>
              <div><label class="form-label">Discount Price (₹)</label><div class="input-wrap"><i class="fas fa-tag inp-icon"></i><input type="number" name="discount_price" class="form-control" step="0.01" min="0" value="{{ old('discount_price',0) }}"></div></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="alert alert-info" style="font-size:12px;margin-bottom:14px"><i class="fas fa-info-circle"></i> Course will be submitted for admin approval before going live.</div>
            <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-paper-plane"></i> Submit for Review</button>
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-light btn-block mt-2">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<script>
function prevThumb(i){if(i.files[0]){const r=new FileReader();r.onload=e=>{document.getElementById('thumbPrev').src=e.target.result;document.getElementById('thumbPrev').style.display='block';document.getElementById('thumbPlaceholder').style.display='none';};r.readAsDataURL(i.files[0]);}}
function togglePricing(cb){document.getElementById('priceFields').style.display=cb.checked?'none':'block';}
</script>
@endsection
