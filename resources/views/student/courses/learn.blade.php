@extends('layouts.student')

@section('title', $lesson->title . ' – ' . $course->title)

@section('content')
<div class="page-content p-0">
    <div class="learn-container d-flex" style="height: calc(100vh - 70px);">

        <!-- Lessons Sidebar -->
        <div class="learn-sidebar bg-dark" style="width: 340px; overflow-y: auto; border-right: 1px solid #334155;">
            <div class="p-4 border-bottom border-secondary">
                <a href="{{ route('student.courses.index') }}" class="text-light text-decoration-none d-flex align-items-center gap-2 mb-3">
                    <i class="fas fa-arrow-left"></i> Back to My Courses
                </a>
                <h5 class="text-white mb-1">{{ $course->title }}</h5>

                <div class="d-flex justify-content-between text-light small mb-2">
                    <span>Progress</span>
                    <strong>{{ $courseProgress }}%</strong>
                </div>
                <div class="progress" style="height: 7px;">
                    <div class="progress-bar bg-primary" style="width: {{ $courseProgress }}%"></div>
                </div>
            </div>

            <div class="p-3">
                @foreach($course->sections as $sec)
                <div class="sec-label px-3 py-2 text-uppercase small fw-bold text-muted">
                    {{ $sec->title }}
                </div>
                @foreach($sec->lessons->where('is_published', true)->sortBy('order_no') as $l)
                <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $l->id]) }}" class="lesson-link d-flex align-items-center gap-3 p-3 text-light text-decoration-none rounded {{ $l->id == $lesson->id ? 'active' : '' }}">
                    <div class="lesson-icon {{ in_array($l->id, $progress) ? 'done' : 'pending' }}">
                        <i class="fas fa-{{ in_array($l->id, $progress) ? 'check' : (['video'=>'play','pdf'=>'file-pdf','text'=>'align-left'][$l->type] ?? 'play') }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div>{{ $l->title }}</div>
                        <small class="text-muted">
                            {{ ucfirst($l->type) }} • {{ $l->duration ?? 'N/A' }} min
                        </small>
                    </div>
                </a>
                @endforeach
                @endforeach
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-grow-1 d-flex flex-column">

            <!-- Top Navigation Bar -->
            <div class="bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light" id="toggle-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4 class="mb-0">{{ $lesson->title }}</h4>
                </div>

                <button id="markCompleteBtn"
                    class="btn {{ $isCompleted ? 'btn-success' : 'btn-primary' }} px-4"
                    data-lesson-id="{{ $lesson->id }}"
                    data-course-id="{{ $course->id }}">
                    <i class="fas fa-{{ $isCompleted ? 'check-circle' : 'circle' }}"></i>
                    {{ $isCompleted ? 'Completed' : 'Mark as Complete' }}
                </button>
            </div>

            <!-- Video Player -->
            @if($lesson->type === 'video' && $lesson->content)
            <div style="position: relative; padding-bottom: 56.25%; background: #000; flex-shrink: 0;">
                @php
                $embedUrl = null;
                $videoUrl = $lesson->content;
                if (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')) {
                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?]+)/', $videoUrl, $matches);
                if (!empty($matches[1])) {
                $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                }
                }
                @endphp

                @if($embedUrl)
                <iframe src="{{ $embedUrl }}"
                    style="position:absolute; top:0; left:0; width:100%; height:100%;"
                    frameborder="0" allowfullscreen
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                </iframe>
                @else
                <video controls style="position:absolute; top:0; left:0; width:100%; height:100%;">
                    <source src="{{ $videoUrl }}" type="video/mp4">
                </video>
                @endif
            </div>
            @endif

            <!-- Lesson Content -->
            <div class="p-4 flex-grow-1 overflow-auto bg-light">
                @if($lesson->description)
                <p class="lead text-dark">{{ $lesson->description }}</p>
                @endif

                @if($lesson->type === 'text' && $lesson->content)
                <div class="card">
                    <div class="card-body">
                        {!! nl2br(e($lesson->content)) !!}
                    </div>
                </div>
                @endif

                <!-- Navigation -->
                <div class="mt-5 d-flex gap-3">
                    @if($prevLesson)
                    <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $prevLesson->id]) }}" class="btn btn-outline-secondary flex-fill">
                        ← Previous Lesson
                    </a>
                    @endif
                    @if($nextLesson)
                    <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $nextLesson->id]) }}" class="btn btn-primary flex-fill">
                        Next Lesson →
                    </a>
                    @else
                    <a href="{{ route('student.courses.index') }}"
                        class="btn btn-success flex-fill">
                        <i class="fas fa-trophy"></i> Finish Course
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Toggle Sidebar
        $('#toggle-sidebar').on('click', function() {
            $('.learn-sidebar').toggleClass('d-none');
        });

        // Mark Complete
        $('#markCompleteBtn').on('click', function() {
            const btn = $(this);
            $.ajax({
                url: '/student/lesson/complete',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    course_id: btn.data('course-id'),
                    lesson_id: btn.data('lesson-id')
                },
                success: function() {
                    location.reload();
                }
            });
        });
    });
</script>
@endsection