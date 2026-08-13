{{-- resources/views/partials/call-listener.blade.php --}}
@auth
<script>
// =============================================
// ===== GLOBAL CALL SYSTEM (works on every page) =====
// =============================================

function initiateCall(receiverId, callType) {
    if (!receiverId) {
        alert('Please select a user to call.');
        return;
    }

    Swal.fire({
        title: '📞 Calling...',
        text: 'Connecting to user...',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => { Swal.showLoading(); }
    });

    $.ajax({
        url: '{{ route("call.initiate") }}',
        method: 'POST',
        data: {
            receiver_id: receiverId,
            call_type: callType,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                Swal.close();
                // 🔥 role=caller tag karo taki call page pata kare ye caller hai
                var url = callType === 'video'
                    ? '{{ route("call.index", "") }}/' + receiverId + '?role=caller'
                    : '{{ route("call.audio", "") }}/' + receiverId + '?role=caller';
                window.open(url, '_blank');
            }
        },
        error: function(xhr) {
            Swal.fire({
                title: '❌ Call Failed',
                text: xhr.responseJSON?.message || 'Could not initiate call',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
}

// ===== Listen for Incoming Calls (GLOBAL — har page pe active) =====
// ===== Wait until Echo is actually ready (fixes Vite module timing race) =====
function waitForEcho(callback) {
    if (window.Echo) {
        callback();
    } else {
        setTimeout(function() { waitForEcho(callback); }, 100);
    }
}

waitForEcho(function() {
    window.Echo.private('user.' + {{ auth()->id() }})
        .listen('.incoming-call', function(data) {
            console.log('📞 Incoming call:', data);
            showIncomingCallPopup(data);
        })
        .listen('.call-accepted', function(data) {
            console.log('✅ Call accepted:', data);
            handleCallAccepted(data);
        })
        .listen('.call-rejected', function(data) {
            console.log('❌ Call rejected:', data);
            handleCallRejected(data);
        })
        .listen('.call-ended', function(data) {
            console.log('🔴 Call ended:', data);
            handleCallEnded(data);
        });
});

function showIncomingCallPopup(data) {
    var callType = data.call_type === 'video' ? '📹 Video' : '📞 Audio';

    Swal.fire({
        title: '📞 Incoming ' + data.call_type + ' Call',
        html: `
            <div style="text-align:center;">
                <img src="${data.caller_avatar || '{{ asset('assets/images/default-avatar.svg') }}'}"
                     style="width:80px; height:80px; border-radius:50%; margin-bottom:10px;">
                <h5 style="margin:0;">${data.caller_name}</h5>
                <p style="color:#6c757d; margin:4px 0;">${callType} Call</p>
                <div style="display:flex; gap:20px; justify-content:center; margin-top:15px;">
                    <button onclick="acceptCall('${data.call_id}', ${data.caller_id}, '${data.call_type}')"
                            style="padding:10px 30px; background:#28a745; color:#fff; border:none; border-radius:30px; font-size:16px; font-weight:600; cursor:pointer;">
                        <i class="fas fa-phone"></i> Accept
                    </button>
                    <button onclick="rejectCall('${data.call_id}', ${data.caller_id})"
                            style="padding:10px 30px; background:#dc3545; color:#fff; border:none; border-radius:30px; font-size:16px; font-weight:600; cursor:pointer;">
                        <i class="fas fa-phone-slash"></i> Reject
                    </button>
                </div>
            </div>
        `,
        showConfirmButton: false,
        showCloseButton: true,
        allowOutsideClick: false,
        didOpen: () => { playRingtone(); },
        willClose: () => { stopRingtone(); }
    });
}

// 🔥 call_type bhi receive karta hai, isliye sahi route (audio/video) khulta hai
function acceptCall(callId, callerId, callType) {
    Swal.close();
    stopRingtone();

    $.ajax({
        url: '{{ route("call.accept") }}',
        method: 'POST',
        data: {
            call_id: callId,
            caller_id: callerId,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                var url = callType === 'video'
                    ? '{{ route("call.index", "") }}/' + callerId + '?role=callee'
                    : '{{ route("call.audio", "") }}/' + callerId + '?role=callee';
                window.open(url, '_blank');
            }
        },
        error: function() {
            alert('Failed to accept call');
        }
    });
}

function rejectCall(callId, callerId) {
    Swal.close();
    stopRingtone();

    $.ajax({
        url: '{{ route("call.reject") }}',
        method: 'POST',
        data: {
            call_id: callId,
            caller_id: callerId,
            _token: '{{ csrf_token() }}'
        }
    });
}

function handleCallAccepted(data) {
    Swal.fire({ title: '✅ Call Accepted', text: 'User has accepted the call', icon: 'success', timer: 2000, showConfirmButton: false });
}

function handleCallRejected(data) {
    Swal.fire({ title: '❌ Call Rejected', text: 'User declined the call', icon: 'error', timer: 2000, showConfirmButton: false });
    // agar hum khud call page pe hain, to use auto-close bhi karo
    if (typeof endAudioCall === 'function') endAudioCall();
    if (typeof endVideoCall === 'function') endVideoCall();
}

function handleCallEnded(data) {
    Swal.fire({ title: '🔴 Call Ended', text: 'The call has ended', icon: 'info', timer: 2000, showConfirmButton: false });
    if (typeof endAudioCall === 'function') endAudioCall();
    if (typeof endVideoCall === 'function') endVideoCall();
}

function playRingtone() {
    try {
        var audio = new Audio('/assets/sounds/ringtone.mp3');
        audio.loop = true;
        audio.play();
        window.ringtone = audio;
    } catch(e) {
        console.log('Ringtone not available');
    }
}

function stopRingtone() {
    if (window.ringtone) {
        window.ringtone.pause();
        window.ringtone.currentTime = 0;
    }
}
</script>
@endauth