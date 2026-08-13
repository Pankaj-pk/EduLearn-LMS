@extends('layouts.student')

@section('content')
<div class="page-content">
    <div style="text-align:center; padding:60px 20px;">
        <h3>🔍 Pusher Test</h3>
        <p>Open console (F12) to see results</p>
        <div id="testResult" style="margin-top:20px; padding:20px; background:#f0f0f0; border-radius:10px;">
            Waiting for Pusher...
        </div>
    </div>
</div>

<script>
    console.log('🔍 Testing Pusher...');
    
    if (window.Echo) {
        console.log('✅ Echo available');
        document.getElementById('testResult').innerHTML = '✅ Echo available. Waiting for message...';
        
        window.Echo.channel('test-channel')
            .listen('.test-event', function(e) {
                console.log('✅ Pusher Test Success:', e.message);
                document.getElementById('testResult').innerHTML = `
                    <div style="color:#28a745; font-weight:bold;">
                        ✅ Pusher is working!<br>
                        Message: ${e.message}
                    </div>
                `;
                alert('Pusher is working! Message: ' + e.message);
            });
    } else {
        console.log('❌ Echo not available');
        document.getElementById('testResult').innerHTML = '❌ Echo not available';
    }
</script>
@endsection