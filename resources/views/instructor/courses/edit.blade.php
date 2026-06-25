@extends('layouts.instructor')
@section('title','Edit Course')
@section('content')
<div class="page-content">
  <ul class="nav nav-tabs mb-4" style="border-bottom:2px solid var(--gray-4)">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#info" style="font-weight:600"><i class="fas fa-info-circle me-1"></i>Course Info</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#curriculum" style="font-weight:600"><i class="fas fa-list me-1"></i>Curriculum</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#quizzes" style="font-weight:600"><i class="fas fa-question-circle me-1"></i>Quizzes</a></li>
  </ul>
  <div class="tab-content"> 
    {{-- Info Tab --}}
    <div class="tab-pane fade show active" id="info">
      <form method="POST" action="{{ route('instructor.courses.update',$course->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="card mb-4">
              <div class="card-header"><h5>Course Information</h5></div>
              <div class="card-body">
                <div class="mb-3"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" value="{{ $course->title }}" required></div>
                <div class="mb-3"><label class="form-label">Short Description</label><input type="text" name="short_description" class="form-control" value="{{ $course->short_description }}"></div>
                <div class="mb-3"><label class="form-label">Full Description</label><textarea name="description" class="form-control" rows="5">{{ $course->description }}</textarea></div>
                <div class="row g-3">
                  <div class="col-md-4"><label class="form-label">Category</label><select name="category_id" class="form-select">@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ $course->category_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
                  <div class="col-md-4"><label class="form-label">Level</label><select name="level" class="form-select">@foreach(['beginner','intermediate','advanced','all'] as $l)<option value="{{ $l }}" {{ $course->level===$l?'selected':'' }}>{{ ucfirst($l) }}</option>@endforeach</select></div>
                  <div class="col-md-4"><label class="form-label">Language</label><input type="text" name="language" class="form-control" value="{{ $course->language }}"></div>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-header"><h5>Requirements & Outcomes</h5></div>
              <div class="card-body">
                <div class="mb-3"><label class="form-label">Requirements</label><textarea name="requirements" class="form-control" rows="4">{{ $course->requirements }}</textarea></div>
                <div><label class="form-label">What Students Will Learn</label><textarea name="what_you_learn" class="form-control" rows="4">{{ $course->what_you_learn }}</textarea></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card mb-4">
              <div class="card-header"><h5>Thumbnail</h5></div>
              <div class="card-body">
                <img src="{{ $course->thumbnail_url }}" id="thumbPrev" style="width:100%;height:140px;object-fit:cover;border-radius:8px;margin-bottom:12px">
                <input type="file" name="thumbnail" accept="image/*" class="form-control" onchange="prevThumb(this)">
              </div>
            </div>
            <div class="card mb-4">
              <div class="card-header"><h5>Pricing</h5></div>
              <div class="card-body">
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:12px;cursor:pointer">
                  <input type="checkbox" name="is_free" id="isFree" {{ $course->is_free?'checked':'' }} onchange="togglePricing(this)">
                  <span style="font-weight:600;color:var(--success)">Free Course</span>
                </label>
                <div id="priceFields" {{ $course->is_free?'style="display:none"':'' }}>
                  <div class="mb-2"><label class="form-label">Price (₹)</label><input type="number" name="price" class="form-control" step="0.01" value="{{ $course->price }}"></div>
                  <div><label class="form-label">Discount Price (₹)</label><input type="number" name="discount_price" class="form-control" step="0.01" value="{{ $course->discount_price }}"></div>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <div style="margin-bottom:12px"><div style="font-size:12px;color:var(--gray)">Status</div><span class="badge badge-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$course->status]??'secondary' }}">{{ ucfirst($course->status) }}</span></div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save Changes</button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>

    {{-- Curriculum Tab --}}
    <div class="tab-pane fade" id="curriculum">
      <div class="row g-4">
        <div class="col-lg-8">
          {{-- Add Section --}}
          <div class="card mb-4">
            <div class="card-header"><h5><i class="fas fa-plus-circle text-primary me-2"></i>Add Section</h5></div>
            <div class="card-body">
              <form method="POST" action="{{ route('instructor.sections.store',$course->id) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-8"><label class="form-label">Section Title</label><input type="text" name="title" class="form-control" placeholder="e.g. Introduction" required></div>
                <div class="col-md-2"><label class="form-label">Order</label><input type="number" name="order_no" class="form-control" value="{{ $course->sections->count()+1 }}"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100 mt-4"><i class="fas fa-plus"></i> Add</button></div>
              </form>
            </div>
          </div>

          {{-- Sections --}}
          @foreach($course->sections as $sec)
          <div class="card mb-3">
            <div class="card-header" style="background:var(--primary-light)">
              <div style="display:flex;align-items:center;gap:10px">
                <h6 style="margin:0;color:var(--primary)"><i class="fas fa-grip-vertical me-2" style="color:var(--gray-3)"></i>{{ $sec->title }}</h6>
                <span class="badge badge-primary ms-auto">{{ $sec->lessons->count() }} lessons</span>
                <form action="{{ route('instructor.sections.destroy',$sec->id) }}" method="POST" style="margin:0">@csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this section and all lessons?"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </div>
            <div class="card-body" style="padding:0">
              @foreach($sec->lessons as $lesson)
              <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--gray-5)">
                <div style="width:30px;height:30px;border-radius:8px;background:{{ ['video'=>'var(--info-light)','pdf'=>'var(--danger-light)','text'=>'var(--success-light)'][$lesson->type] }};display:flex;align-items:center;justify-content:center;font-size:11px;color:{{ ['video'=>'var(--info)','pdf'=>'var(--danger)','text'=>'var(--success)'][$lesson->type] }};flex-shrink:0"><i class="fas fa-{{ ['video'=>'play','pdf'=>'file-pdf','text'=>'align-left'][$lesson->type] }}"></i></div>
                <div style="flex:1"><div style="font-size:13px;font-weight:600">{{ $lesson->title }}</div><div style="font-size:11px;color:var(--gray)">{{ ucfirst($lesson->type) }} • {{ $lesson->duration }}min @if($lesson->is_preview) • <span style="color:var(--success)">Preview</span>@endif</div></div>
                <form action="{{ route('instructor.lessons.destroy',$lesson->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete lesson?"><i class="fas fa-trash"></i></button></form>
              </div>
              @endforeach
              {{-- Add Lesson Form --}}
              <div style="padding:16px;background:var(--gray-6)">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--gray);margin-bottom:10px">Add Lesson to this Section</div>
                <form method="POST" action="{{ route('instructor.lessons.store',$sec->id) }}" enctype="multipart/form-data">
                  @csrf
                  <div class="row g-2 mb-2">
                    <div class="col-md-5"><input type="text" name="title" class="form-control" placeholder="Lesson title" required></div>
                    <div class="col-md-3"><select name="type" class="form-select" id="ltype_{{ $sec->id }}" onchange="toggleLT('{{ $sec->id }}',this.value)"><option value="video">Video</option><option value="pdf">PDF</option><option value="text">Text</option></select></div>
                    <div class="col-md-2"><input type="number" name="duration" class="form-control" placeholder="Mins"></div>
                    <div class="col-md-2"><input type="number" name="order_no" class="form-control" placeholder="Order"></div>
                  </div>
                  <div id="vf_{{ $sec->id }}" class="mb-2"><input type="text" name="video_url" class="form-control" placeholder="YouTube/Vimeo URL"></div>
                  <div id="pf_{{ $sec->id }}" class="mb-2" style="display:none"><input type="file" name="pdf_file" class="form-control" accept=".pdf"></div>
                  <div id="tf_{{ $sec->id }}" class="mb-2" style="display:none"><textarea name="text_content" class="form-control" rows="3" placeholder="Lesson text content..."></textarea></div>
                  <div style="display:flex;align-items:center;gap:12px">
                    <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer"><input type="checkbox" name="is_preview"> Free Preview</label>
                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Add Lesson</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          @endforeach
          @if($course->sections->isEmpty())
          <div class="empty-state"><div class="empty-icon"><i class="fas fa-layer-group"></i></div><h5>No sections yet</h5><p>Add your first section above to start organizing content.</p></div>
          @endif
        </div>
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header"><h5>Course Stats</h5></div>
            <div class="card-body">
              @foreach([['Sections',$course->sections->count()],['Lessons',$course->total_lessons],['Enrolled',$course->total_enrolled],['Status',ucfirst($course->status)]] as [$l,$v])
              <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-5)"><span style="color:var(--gray)">{{ $l }}</span><span class="fw-bold">{{ $v }}</span></div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Quizzes Tab --}}
    <div class="tab-pane fade" id="quizzes">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header"><h5>Course Quizzes</h5><a href="{{ route('instructor.quizzes.create') }}?course_id={{ $course->id }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Quiz</a></div>
            <div class="table-wrap">
              <table class="table">
                <thead><tr><th>Title</th><th>Questions</th><th>Time</th><th>Passing</th><th>Action</th></tr></thead>
                <tbody>
                  @forelse($course->quizzes as $q)
                  <tr>
                    <td class="fw-bold">{{ $q->title }}</td>
                    <td><span class="badge badge-info">{{ $q->questions->count() }}</span></td>
                    <td>{{ $q->time_limit ? $q->time_limit.'min' : 'No limit' }}</td>
                    <td>{{ $q->passing_marks }}%</td>
                    <td><a href="{{ route('instructor.quizzes.edit',$q->id) }}" class="btn btn-sm btn-light"><i class="fas fa-edit"></i></a></td>
                  </tr>
                  @empty
                  <tr><td colspan="5" class="text-center text-muted p-4">No quizzes yet</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function prevThumb(i){if(i.files[0]){const r=new FileReader();r.onload=e=>document.getElementById('thumbPrev').src=e.target.result;r.readAsDataURL(i.files[0]);}}
function togglePricing(cb){document.getElementById('priceFields').style.display=cb.checked?'none':'block';}
function toggleLT(sid,t){['vf','pf','tf'].forEach(p=>{document.getElementById(p+'_'+sid).style.display='none';});document.getElementById({video:'vf',pdf:'pf',text:'tf'}[t]+'_'+sid).style.display='';}
</script>
@endsection
