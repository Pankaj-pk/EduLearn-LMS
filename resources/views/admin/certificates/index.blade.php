@extends('layouts.admin')
@section('title','Certificates')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header"><h5>All Certificates <span class="badge badge-primary ms-2">{{ $certificates->total() }}</span></h5></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Student</th><th>Course</th><th>Certificate ID</th><th>Issued</th><th>View</th></tr></thead>
        <tbody>
          @forelse($certificates as $c)
          <tr>
            <td><div class="fw-bold">{{ $c->user->name }}</div><div style="font-size:11px;color:var(--gray)">{{ $c->user->email }}</div></td>
            <td class="truncate" style="max-width:200px">{{ $c->course->title }}</td>
            <td><span style="font-family:monospace;font-size:12px;background:var(--gray-5);padding:3px 8px;border-radius:4px">{{ $c->certificate_uid }}</span></td>
            <td style="font-size:12px">{{ $c->created_at->format('M d, Y') }}</td>
            <td><a href="{{ route('student.certificates.download',$c->id) }}" target="_blank" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a></td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted p-4">No certificates issued yet</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $certificates->links() }}</div>
  </div>
</div>
@endsection
