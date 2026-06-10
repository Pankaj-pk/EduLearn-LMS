<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#f5f0e8;display:flex;align-items:center;justify-content:center;min-height:100vh;font-family:'Plus Jakarta Sans',sans-serif;padding:20px}
.cert{width:900px;max-width:100%;background:#fff;border:12px solid #6C3EF4;padding:60px;position:relative;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.15)}
.cert::before{content:'';position:absolute;inset:20px;border:2px solid rgba(108,62,244,.25);pointer-events:none}
.cert-logo{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:20px}
.cert-icon{width:48px;height:48px;background:#6C3EF4;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px}
.cert-brand{font-size:1.4rem;font-weight:800;color:#0F172A}
.cert-title{font-family:'Playfair Display',serif;font-size:3rem;color:#6C3EF4;margin-bottom:8px}
.cert-sub{font-size:1rem;color:#64748B;letter-spacing:3px;text-transform:uppercase;margin-bottom:28px}
.cert-name{font-family:'Playfair Display',serif;font-size:2.8rem;color:#0F172A;border-bottom:3px solid #6C3EF4;display:inline-block;padding-bottom:8px;margin-bottom:20px}
.cert-course{font-family:'Playfair Display',serif;font-size:1.8rem;color:#6C3EF4;margin:10px 0 20px}
.cert-footer{display:flex;justify-content:space-between;align-items:flex-end;margin-top:40px;padding-top:20px;border-top:1px solid #E2E8F0}
.cert-seal{width:80px;height:80px;border-radius:50%;background:#6C3EF4;display:flex;align-items:center;justify-content:center;color:#fff;font-size:30px}
@media print{body{background:#fff}.cert{box-shadow:none}}
</style>
</head>
<body>
<div class="cert">
  <div class="cert-logo">
    <div class="cert-icon">🎓</div>
    <div class="cert-brand">EduLearn LMS</div>
  </div>
  <div class="cert-title">Certificate</div>
  <div class="cert-sub">of Completion</div>
  <div style="color:#64748B;font-size:1rem;margin-bottom:16px">This is to certify that</div>
  <div class="cert-name">{{ $cert->user->name }}</div>
  <div style="color:#64748B;font-size:1rem;margin-bottom:8px">has successfully completed the course</div>
  <div class="cert-course">{{ $cert->course->title }}</div>
  <div style="color:#64748B;font-size:14px">Issued on {{ $cert->created_at->format('F d, Y') }}</div>
  <div class="cert-footer">
    <div>
      <div style="font-size:20px;font-family:'Playfair Display',serif;color:#0F172A;border-bottom:2px solid #0F172A;padding-bottom:4px;margin-bottom:4px">EduLearn Admin</div>
      <div style="font-size:12px;color:#94A3B8">Platform Director</div>
    </div>
    <div class="cert-seal">🏆</div>
    <div style="text-align:right">
      <div style="font-size:12px;color:#94A3B8">Certificate ID: {{ $cert->certificate_uid }}</div>
      <div style="font-size:12px;color:#94A3B8;margin-top:4px">Verify at: edulearn.com/verify</div>
    </div>
  </div>
</div>
<script>window.onload = () => window.print();</script>
</body>
</html>
