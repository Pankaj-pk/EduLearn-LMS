@extends('layouts.student')
@section('title', 'My Courses')
@section('content')
    <div class="page-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 style="margin:0">My Courses</h4>
                <p style="color:var(--gray);margin:0">{{ $enrollments->total() }} enrolled</p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- View Toggle -->
                <div class="btn-group" role="group">
                    <button id="gridViewBtn" class="btn btn-outline-primary active" title="Grid View">
                        <i class="fas fa-th"></i>
                    </button>
                    <button id="tableViewBtn" class="btn btn-outline-primary" title="Table View">
                        <i class="fas fa-list"></i>
                    </button>
                </div>

                <a href="{{ route('courses.index') }}" class="btn btn-primary">
                    <i class="fas fa-search"></i> Find More
                </a>
            </div>
        </div>

        @if ($enrollments->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-book-open"></i></div>
                <h5>No courses yet</h5>
                <p>Browse our library and enroll in your first course.</p>
                <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse Courses</a>
            </div>
        @else
            <!-- Grid View -->
            <div id="gridView" class="row g-4">
                @foreach ($enrollments as $e)
                    <div class="col-md-6 col-xl-4">
                        <div class="course-card">
                            <div style="position:relative">
                                <img src="{{ $e->course->thumbnail_url }}" class="course-thumb"
                                    onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
                                @if ($e->progress >= 100)
                                    <div
                                        style="position:absolute;top:10px;right:10px;background:var(--success);color:#fff;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700">
                                        <i class="fas fa-check-circle me-1"></i>Completed
                                    </div>
                                @endif
                            </div>
                            <div class="course-body" style="flex:1">
                                <h5>{{ $e->course->title }}</h5>
                                <div style="font-size:12px;color:var(--gray);margin-bottom:12px">
                                    {{ $e->course->instructor->name }}</div>

                                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:6px">
                                    <span style="color:var(--gray)">Progress</span>
                                    <span
                                        style="font-weight:700;color:{{ $e->progress >= 100 ? 'var(--success)' : 'var(--primary)' }}">{{ $e->progress }}%</span>
                                </div>
                                <div class="progress-wrap">
                                    <div class="progress-fill {{ $e->progress >= 100 ? 'success' : '' }}"
                                        data-width="{{ $e->progress }}"></div>
                                </div>
                            </div>
                            <div class="course-footer">
                                @if ($e->progress >= 100)
                                    @php $cert = auth()->user()->certificates()->where('course_id',$e->course_id)->first() @endphp
                                    @if ($cert)
                                        {{-- <a href="{{ route('student.certificates.download',$cert->id) }}" class="btn btn-sm btn-success">
                                          <i class="fas fa-certificate"></i> Certificate
                                        </a> --}}
                                        <a href="{{ route('student.certificates.index')}}"
                                            class="btn btn-sm btn-success">
                                            <i class="fas fa-certificate"></i> Certificate
                                        </a>
                                    @else
                                        <a href="{{ route('student.certificates.generate', $e->course_id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-award"></i> Get Cert
                                        </a>
                                    @endif
                                @endif
                                <a href="{{ route('student.learn', $e->course_id) }}"
                                    class="btn btn-primary btn-sm ms-auto">
                                    <i class="fas fa-play"></i> {{ $e->progress > 0 ? 'Continue' : 'Start' }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Table View -->
            <div id="tableView" class="table-responsive" style="display: none;">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Instructor</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enrollments as $e)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $e->course->thumbnail_url }}" width="50" height="35"
                                            class="me-3 rounded"
                                            onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'"
                                            style="object-fit:cover">
                                        <div>
                                            <strong>{{ $e->course->title }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $e->course->instructor->name }}</td>
                                <td>
                                    <div style="width:180px">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">Progress</small>
                                            <small><strong>{{ $e->progress }}%</strong></small>
                                        </div>
                                        <div class="progress" style="height:6px">
                                            <div class="progress-bar {{ $e->progress >= 100 ? 'bg-success' : 'bg-primary' }}"
                                                style="width: {{ $e->progress }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($e->progress >= 100)
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-primary">In Progress</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($e->progress >= 100)
                                        @php $cert = auth()->user()->certificates()->where('course_id',$e->course_id)->first() @endphp
                                        @if ($cert)
                                            <a href="{{ route('student.certificates.download', $cert->id) }}"
                                                class="btn btn-sm btn-success me-2">
                                                <i class="fas fa-certificate"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('student.certificates.generate', $e->course_id) }}"
                                                class="btn btn-sm btn-warning me-2">
                                                <i class="fas fa-award"></i>
                                            </a>
                                        @endif
                                    @endif

                                    <a href="{{ route('student.learn', $e->course_id) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-play"></i> {{ $e->progress > 0 ? 'Continue' : 'Start' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $enrollments->links() }}</div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const gridBtn = document.getElementById('gridViewBtn');
            const tableBtn = document.getElementById('tableViewBtn');
            const gridView = document.getElementById('gridView');
            const tableView = document.getElementById('tableView');

            gridBtn.addEventListener('click', () => {
                gridBtn.classList.add('active');
                tableBtn.classList.remove('active');
                gridView.style.display = 'flex';
                tableView.style.display = 'none';
            });

            tableBtn.addEventListener('click', () => {
                tableBtn.classList.add('active');
                gridBtn.classList.remove('active');
                gridView.style.display = 'none';
                tableView.style.display = 'block';
            });
        });
    </script>
@endsection
