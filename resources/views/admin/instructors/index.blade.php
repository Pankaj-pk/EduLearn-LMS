@extends('layouts.admin')
@section('title','Instructors')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header"><h5>All Instructors <span class="badge badge-primary ms-2">{{ $instructors->total() }}</span></h5>
  
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInstructorModal">
  <i class="fas fa-plus"></i> Add New
</button> 
  
  </div>
    <div class="card-body" style="padding-bottom:0;border-bottom:1px solid var(--gray-4)">
      <form class="row g-2" method="GET">
        <div class="col-md-6"><div class="input-wrap"><i class="fas fa-search inp-icon"></i><input type="text" name="q" class="form-control" placeholder="Search..." value="{{ request('q') }}"></div></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
      </form>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Instructor</th><th>Email</th><th>Courses</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($instructors as $i)
          <tr>
            <td><div style="display:flex;align-items:center;gap:8px"><img src="{{ $i->avatar_url }}" class="avatar avatar-sm" alt=""><div><div class="fw-bold">{{ $i->name }}</div></div></div></td>
            <td>{{ $i->email }}</td>
            <td><span class="badge badge-info">{{ $i->courses_count }}</span></td>
            <td style="font-size:12px">{{ $i->created_at->format('M d, Y') }}</td>
            <td><span class="badge badge-{{ $i->is_active?'success':'danger' }}">{{ $i->is_active?'Active':'Blocked' }}</span></td>
            <td><a href="{{ route('admin.users.toggle',$i->id) }}" class="btn btn-sm btn-{{ $i->is_active?'warning':'success' }}"><i class="fas fa-{{ $i->is_active?'ban':'check' }}"></i></a></td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted p-4">No instructors found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $instructors->links() }}</div>
  </div>
</div>

<!-- ====================== ADD instructor MODAL ====================== -->
<div class="modal fade" id="addInstructorModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New instructor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="addInstructorForm" method="POST" action="{{ route('admin.instructors.store') }}">
        @csrf
        
        <div class="modal-body">
              <div id="instructorErrors" class="alert alert-danger d-none"></div>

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
            <input type="text" class="form-control bg-light" value="Instructor" readonly>
            <input type="hidden" name="role" value="instructor">
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Create Instructor
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>@push('scripts')
<script>
$(document).ready(function() {

    $('#addInstructorModal').on('show.bs.modal', function () {
        $('#instructorErrors').addClass('d-none').html('');
        $('#addInstructorForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
    });

    $('#addInstructorForm').on('submit', function(e) {

        e.preventDefault();

        let form = $(this);
        let submitBtn = form.find('button[type="submit"]');
        let originalText = submitBtn.html();

        $('#instructorErrors').addClass('d-none').html('');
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

                    $('#instructorErrors').addClass('d-none').html('');

                    let modal = bootstrap.Modal.getInstance(
                        document.getElementById('addInstructorModal')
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

                    $('#instructorErrors')
                        .removeClass('d-none')
                        .html(html);

                } else {

                    $('#instructorErrors')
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