@extends('layouts.student')
@section('title', 'Certificates')
@section('content')

<div class="page-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 style="margin:0">My Certificates</h4>
            <p style="color:var(--gray);margin:0">{{ $certificates->count() }} earned</p>
        </div>
    </div>

    @if($certificates->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-certificate"></i></div>
            <h5>No certificates yet</h5>
            <p>Complete a course 100% to earn your certificate.</p>
            <a href="{{ route('student.courses.index') }}" class="btn btn-primary">My Courses</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($certificates as $cert)
                @php
                    $canDownload = auth()->user()->canDownloadCertificate();
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="card" style="overflow:hidden">
                        <div style="background:linear-gradient(135deg,#6C3EF4,#5328D4);padding:24px;text-align:center;position:relative">
                            <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1)"></div>
                            <i class="fas fa-certificate" style="font-size:48px;color:rgba(255,255,255,.9);margin-bottom:8px;display:block"></i>
                            <div style="color:#fff;font-size:11px;text-transform:uppercase;letter-spacing:2px;opacity:.8">Certificate of Completion</div>
                        </div>
                        <div class="card-body">
                            <h5 class="truncate">{{ $cert->course->title }}</h5>
                            <div style="font-size:12px;color:var(--gray);margin-bottom:4px">
                                <i class="fas fa-calendar-alt me-1"></i>{{ $cert->created_at->format('F d, Y') }}
                            </div>
                            <div style="font-size:11px;color:var(--gray-2);font-family:monospace">{{ $cert->certificate_uid }}</div>
                        </div>
                        <div class="card-footer d-flex gap-2">
                            @if($canDownload)
                                <a href="{{ route('student.certificates.download', $cert->id) }}" target="_blank" class="btn btn-primary btn-sm flex-fill">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sm flex-fill" onclick="showUpgradeModalForDownload()">
                                    <i class="fas fa-lock"></i> Upgrade to Download
                                </button>
                            @endif
                            <button onclick="navigator.clipboard.writeText('{{ $cert->certificate_uid }}')" class="btn btn-light btn-sm" title="Copy ID">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Upgrade Modal for Certificate Download -->
<div id="upgradeModalDownload" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; max-width:400px; width:90%; padding:32px; text-align:center;">
        <i class="fas fa-crown" style="font-size:48px; color:#f39c12;"></i>
        <h3 style="margin:16px 0 8px;">Upgrade Required</h3>
        <p style="color:#666;">
            Downloading certificates is available only for <strong>Pro and Enterprise</strong> plans.<br>
            Please upgrade to download your certificate.
        </p>
        <div style="display:flex; gap:12px; margin-top:24px; justify-content:center;">
            <a href="{{ route('student.subscription.index') }}" class="btn btn-primary">Upgrade Now</a>
            <button onclick="closeUpgradeModalDownload()" class="btn btn-light">Cancel</button>
        </div>
    </div>
</div>

<script>
    function showUpgradeModalForDownload() {
        document.getElementById('upgradeModalDownload').style.display = 'flex';
    }
    function closeUpgradeModalDownload() {
        document.getElementById('upgradeModalDownload').style.display = 'none';
    }
</script>

@endsection