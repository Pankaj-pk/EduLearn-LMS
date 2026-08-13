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
                        <i class="fas fa-{{ in_array($l->id, $progress) ? 'check' : (['video'=>'play','pdf'=>'file-pdf','text'=>'align-left','document'=>'file-alt'][$l->type] ?? 'play') }}"></i>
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
        <div class="flex-grow-1 d-flex flex-column" style="width: 500px;"> 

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

            <!-- Content Area based on lesson type -->
            <div class="flex-grow-1 overflow-auto bg-light p-4">
                
                @if($lesson->type === 'video')
                    <!-- Video Player -->
                    <div style="position: relative; padding-bottom: 56.25%; background: #000; margin-bottom: 20px;">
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
                            Your browser does not support the video tag.
                        </video>
                        @endif
                    </div>
                    
                    @if($lesson->description)
                    <div class="card">
                        <div class="card-body">
                            <p class="lead text-dark">{{ $lesson->description }}</p>
                        </div>
                    </div>
                    @endif

                @elseif($lesson->type === 'pdf' || $lesson->type === 'document')
                    <!-- PDF/Document Viewer -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                {{ $lesson->title }}
                            </h5>
                            <a href="{{ asset('storage/' . $lesson->content) }}" 
                               class="btn btn-primary btn-sm" 
                               download>
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @php
                                $filePath = storage_path('app/public/' . $lesson->content);
                                $fileExtension = pathinfo($lesson->content, PATHINFO_EXTENSION);
                                $fileUrl = asset('storage/' . $lesson->content);
                            @endphp
                            
                            @if($fileExtension === 'pdf')
                                <!-- PDF Viewer using iframe -->
                                <div style="position: relative; padding-bottom: 100%; height: 0; overflow: hidden; min-height: 600px;">
                                    <iframe src="{{ $fileUrl }}#toolbar=1&navpanes=1&scrollbar=1"
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; min-height: 600px;"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @elseif(in_array($fileExtension, ['doc', 'docx']))
                                <!-- Word Document - Show preview or download option -->
                                <div class="text-center p-5">
                                    <i class="fas fa-file-word" style="font-size: 80px; color: #2b5797;"></i>
                                    <h4 class="mt-3">Microsoft Word Document</h4>
                                    <p class="text-muted">Click download to view this document</p>
                                    <a href="{{ asset('storage/' . $lesson->content) }}" 
                                       class="btn btn-primary mt-3" 
                                       download>
                                        <i class="fas fa-download"></i> Download Document
                                    </a>
                                </div>
                            @else
                                <!-- Other file types -->
                                <div class="text-center p-5">
                                    <i class="fas fa-file-alt" style="font-size: 80px; color: #6c757d;"></i>
                                    <h4 class="mt-3">Document Preview Not Available</h4>
                                    <p class="text-muted">Click download to view this file</p>
                                    <a href="{{ asset('storage/' . $lesson->content) }}" 
                                       class="btn btn-primary mt-3" 
                                       download>
                                        <i class="fas fa-download"></i> Download File
                                    </a>
                                </div>
                            @endif
                        </div>
                        @if($lesson->description)
                        <div class="card-footer bg-white">
                            <p class="mb-0">{{ $lesson->description }}</p>
                        </div>
                        @endif
                    </div>

                @elseif($lesson->type === 'text')
                    <!-- Text Content -->
                    <div class="card">
                        <div class="card-body">
                            @if($lesson->description)
                            <p class="lead text-dark">{{ $lesson->description }}</p>
                            @endif
                            
                            @if($lesson->content)
                            <div class="mt-3">
                                {!! nl2br(e($lesson->content)) !!}
                            </div>
                            @endif
                        </div>
                    </div>

                @else
                    <!-- Default / Unknown type -->
                    <div class="card">
                        <div class="card-body">
                            @if($lesson->description)
                            <p class="lead text-dark">{{ $lesson->description }}</p>
                            @endif
                            
                            @if($lesson->content)
                            <div class="mt-3">
                                <p>Content: {{ $lesson->content }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Navigation -->
                <div class="mt-5 d-flex gap-3">
                    @if($prevLesson)
                    <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $prevLesson->id]) }}" class="btn btn-outline-secondary flex-fill">
                        <i class="fas fa-arrow-left"></i> Previous Lesson
                    </a>
                    @endif
                    @if($nextLesson)
                    <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $nextLesson->id]) }}" class="btn btn-primary flex-fill">
                        Next Lesson <i class="fas fa-arrow-right"></i>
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

<style>
/* Lesson Icon Styles */
.lesson-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #2d3748;
    color: #a0aec0;
    flex-shrink: 0;
}

.lesson-icon.done {
    background: #48bb78;
    color: #fff;
}

.lesson-icon.pending {
    background: #2d3748;
    color: #a0aec0;
}

.lesson-link {
    transition: all 0.2s;
}

.lesson-link:hover {
    background: #2d3748;
}

.lesson-link.active {
    background: #2d3748;
    border-left: 3px solid #4299e1;
}

/* PDF Viewer Styles */
.pdf-viewer-container {
    background: #f1f1f1;
    min-height: 600px;
}

@media (max-width: 768px) {
    .learn-sidebar {
        width: 100% !important;
        height: 300px !important;
    }
    .pdf-viewer-container {
        min-height: 400px;
    }
}
</style>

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
            },
            error: function(xhr) {
                alert('Error marking lesson as complete. Please try again.');
            }
        });
    });
});
</script>
@endsection