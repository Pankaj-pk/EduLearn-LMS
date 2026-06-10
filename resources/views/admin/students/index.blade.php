@extends('layouts.admin')
@section('title','Students')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header">
      <h5>All Students <span class="badge badge-primary ms-2">{{ $students->total() }}</span></h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
  <i class="fas fa-plus"></i> Add New
</button>

    </div>
    <div class="card-body" style="padding-bottom:0;border-bottom:1px solid var(--gray-4)">
      <form class="row g-2" method="GET">
        <div class="col-md-6">
          <div class="input-wrap"><i class="fas fa-search inp-icon"></i>
            <input type="text" name="q" class="form-control" placeholder="Search by name or email..." value="{{ request('q') }}">
          </div>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="fas fa-search"></i> Search</button></div>
        <div class="col-md-2"><a href="{{ route('admin.students.index') }}" class="btn btn-light w-100">Reset</a></div>
      </form>

    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Student</th><th>Email</th><th>Enrolled</th><th>Certs</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($students as $s)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <img src="{{ $s->avatar_url }}" class="avatar avatar-sm" alt="">
                <span class="fw-bold">{{ $s->name }}</span>
              </div>
            </td>
            <td>{{ $s->email }}</td>
            <td><span class="badge badge-info">{{ $s->enrollments_count }}</span></td>
            <td><span class="badge badge-success">{{ $s->certificates_count }}</span></td>
            <td style="font-size:12px">{{ $s->created_at->format('M d, Y') }}</td>
            <td><span class="badge badge-{{ $s->is_active?'success':'danger' }}">{{ $s->is_active?'Active':'Blocked' }}</span></td>
            <td>
              <div style="display:flex;gap:4px">
                <a href="{{ route('admin.students.show',$s->id) }}" class="btn btn-sm btn-light"><i class="fas fa-eye"></i></a>
                <a href="{{ route('admin.users.toggle',$s->id) }}" class="btn btn-sm btn-{{ $s->is_active?'warning':'success' }}"><i class="fas fa-{{ $s->is_active?'ban':'check' }}"></i></a>
                <form action="{{ route('admin.users.destroy',$s->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this student?"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted" style="padding:30px">No students found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $students->links() }}</div>
  </div>
</div>
<!-- ====================== ADD STUDENT MODAL ====================== -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="addStudentForm" method="POST" action="{{ route('admin.students.store') }}">
        @csrf
        
        <div class="modal-body">
          
    <div id="studentErrors" class="alert alert-danger d-none"></div>


          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="8">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>

          <!-- Role (Not Editable) -->
          <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" class="form-control bg-light" value="Student" readonly>
            <input type="hidden" name="role" value="student">
          </div>

        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Create Student
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@push('scripts')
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
        let submitBtn = form.find('button[type="submit"]');
        let originalText = submitBtn.html();

        $('#studentErrors').addClass('d-none').html('');
        $('.is-invalid').removeClass('is-invalid');

        submitBtn
            .html('<i class="fas fa-spinner fa-spin"></i> Creating...')
            .prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),

            success: function(response) {

                if(response.success) {

                    $('#studentErrors').addClass('d-none').html('');

                    let modal = bootstrap.Modal.getInstance(
                        document.getElementById('addStudentModal')
                    );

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

                    $('#studentErrors')
                        .removeClass('d-none')
                        .html(html);

                } else {

                    $('#studentErrors')
                        .removeClass('d-none')
                        .html('Something went wrong. Please try again.');
                }
            },

            complete: function() {

                submitBtn
                    .html(originalText)
                    .prop('disabled', false);
            }
        });

    });

});
</script>
@endpush