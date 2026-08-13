@extends('layouts.admin')
@section('title', 'Students')
@section('content')

<div class="page-content">
  <div class="card">

    <!-- Header -->
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h5 class="mb-0">All Students</h5>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
          <i class="fas fa-plus me-1"></i> Add New
        </button>
        <span class="badge bg-primary">{{ $students->total() }} total</span>
      </div>
    </div>

    <!-- Search Filter -->
    <div class="card-body border-bottom">
      <form class="row g-2" method="GET" action="{{ route('admin.students.index') }}">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="q" class="form-control" placeholder="Search by name or email..." value="{{ request('q') }}">
          </div>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-search me-1"></i> Search
          </button>
        </div>
        <div class="col-md-2">
          <a href="{{ route('admin.students.index') }}" class="btn btn-light w-100">Reset</a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:50px">#</th>
            <th>Student</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Enrolled</th>
            <th>Certificates</th>
            <th>Joined</th>
            <th>Status</th>
            <th class="text-end" style="width:150px">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($students as $s)
          <tr>
            <td>
              {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                @if($s->avatar && $s->avatar != 'default.png')
                  <img src="{{ $s->avatar_url }}" class="rounded-circle" style="width:32px;height:32px;object-fit:cover" alt="">
                @else
                  <div style="width:32px;height:32px;border-radius:50%;background:#6C3EF4;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:600;flex-shrink:0;">
                    {{ strtoupper(substr($s->name, 0, 1)) }}
                  </div>
                @endif
                <span class="fw-bold">{{ $s->name }}</span>
              </div>
            </td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->phone ?? 'N/A' }}</td>
            <td><span class="badge bg-info">{{ $s->enrollments_count ?? 0 }}</span></td>
            <td><span class="badge bg-success">{{ $s->certificates_count ?? 0 }}</span></td>
            <td class="small">{{ $s->created_at->format('d M Y') }}</td>
            <td>
              @if($s->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-danger">Blocked</span>
              @endif
            </td>
            <td class="text-end">
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ route('admin.students.show', $s->id) }}" 
                   class="btn btn-sm btn-outline-primary" title="View">
                  <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('admin.users.toggle', $s->id) }}" 
                   class="btn btn-sm btn-outline-warning" 
                   title="{{ $s->is_active ? 'Block' : 'Activate' }}">
                  <i class="fas fa-{{ $s->is_active ? 'ban' : 'check' }}"></i>
                </a>
                <form action="{{ route('admin.users.destroy', $s->id) }}" method="POST" style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger btn-confirm-delete" 
                          title="Delete" 
                          data-msg="Delete this student?">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center py-5 text-muted">
              <i class="fas fa-users fa-3x opacity-25 mb-3"></i>
              <h6>No students found</h6>
              <p class="small mb-0">Try changing your search criteria</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
          Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
        </div>
        <div>
          {{ $students->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ====================== ADD STUDENT MODAL ====================== -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;overflow:hidden">
      <div class="modal-header" style="background:linear-gradient(135deg, #6C3EF4, #5328D4); color:#fff; border:none;">
        <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> Add New Student</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="addStudentForm" method="POST" action="{{ route('admin.students.store') }}">
        @csrf
        
        <div class="modal-body" style="padding:24px">
          
          <div id="studentErrors" class="alert alert-danger d-none" style="border-radius:12px"></div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required minlength="8">
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
          </div>

          <input type="hidden" name="role" value="student">

          <div class="alert alert-info py-2 mb-0" style="font-size:13px; border-radius:10px">
            <i class="fas fa-info-circle me-1"></i> Student will be created with email verification enabled.
          </div>

        </div>
        
        <div class="modal-footer" style="border-top:1px solid #eee; padding:16px 24px">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-save me-1"></i> Create Student
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {

    $('#addStudentModal').on('show.bs.modal', function () {
        $('#studentErrors').addClass('d-none').html('');
        $('#addStudentForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
    });

    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault();

        let form = $(this);
        let submitBtn = $('#submitBtn');
        let originalText = submitBtn.html();

        $('#studentErrors').addClass('d-none').html('');
        $('.is-invalid').removeClass('is-invalid');

        submitBtn
            .html('<i class="fas fa-spinner fa-spin me-1"></i> Creating...')
            .prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                if(response.success) {
                    let modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
                    modal.hide();
                    location.reload();
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let html = '<ul class="mb-0">';
                    $.each(errors, function(field, messages) {
                        $('[name="' + field + '"]').addClass('is-invalid');
                        $.each(messages, function(index, message) {
                            html += '<li>' + message + '</li>';
                        });
                    });
                    html += '</ul>';
                    $('#studentErrors').removeClass('d-none').html(html);
                } else {
                    $('#studentErrors').removeClass('d-none').html('Something went wrong. Please try again.');
                }
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

});
</script>
@endpush