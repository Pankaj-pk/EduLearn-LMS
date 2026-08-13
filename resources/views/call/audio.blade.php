@extends('layouts.student')
@section('title', 'Audio Call')

@section('content')
<div style="padding:20px; min-height:100vh; background:#f0f2f5; display:flex; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:24px; padding:40px; max-width:500px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,0.1); text-align:center;">
        
        {{-- Call Status --}}
        <div style="margin-bottom:24px;">
            <div style="width:100px; height:100px; border-radius:50%; background:linear-gradient(135deg,#6C3EF4,#4A1FB8); display:flex; align-items:center; justify-content:center; font-size:40px; color:#fff; margin:0 auto 16px; animation: pulse 2s infinite;">
                <i class="fas fa-phone"></i>
            </div>
            <h3 id="callStatus" style="font-weight:700; margin:0;">🔄 Connecting...</h3>
            <p id="callStatusText" style="color:#6c757d; margin:4px 0 0; font-size:14px;">Establishing connection...</p>
        </div>

        {{-- Call Info --}}
        <div style="background:#f8f9fa; border-radius:12px; padding:16px; margin-bottom:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="color:#6c757d;">Caller</span>
                <span style="font-weight:600;">{{ $caller->name ?? 'You' }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                <span style="color:#6c757d;">Receiver</span>
                <span style="font-weight:600;">{{ $receiver->name ?? 'Waiting...' }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                <span style="color:#6c757d;">Call Type</span>
                <span style="font-weight:600;">🎧 Audio</span>
            </div>
        </div>

        {{-- Controls --}}
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <button id="endCallBtn" onclick="endAudioCall()" style="padding:14px 28px; background:#dc3545; color:#fff; border:none; border-radius:50px; font-size:16px; font-weight:600; cursor:pointer; transition:0.3s;"
                    onmouseenter="this.style.background='#c82333';"
                    onmouseleave="this.style.background='#dc3545';">
                <i class="fas fa-phone-slash"></i> End Call
            </button>
            <button onclick="toggleMute()" style="padding:14px 28px; background:#ffc107; color:#333; border:none; border-radius:50px; font-size:16px; font-weight:600; cursor:pointer; transition:0.3s;"
                    onmouseenter="this.style.background='#e0a800';"
                    onmouseleave="this.style.background='#ffc107';">
                <i class="fas fa-microphone"></i> Mute
            </button>
            <button onclick="toggleSpeaker()" style="padding:14px 28px; background:#17a2b8; color:#fff; border:none; border-radius:50px; font-size:16px; font-weight:600; cursor:pointer; transition:0.3s;"
                    onmouseenter="this.style.background='#138496';"
                    onmouseleave="this.style.background='#17a2b8';">
                <i class="fas fa-volume-up"></i> Speaker
            </button>
        </div>

        {{-- Call Timer --}}
        <div id="callTimer" style="margin-top:16px; font-size:14px; color:#6c757d; display:none;">
            <i class="fas fa-clock"></i> <span id="timerDisplay">00:00</span>
        </div>

        <input type="hidden" id="receiverId" value="{{ $receiver->id ?? 0 }}">
    </div>
</div>

<script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
<script>
    let peer = null;
    let localStream = null;
    let call = null;
    let isMuted = false;
    let isSpeaker = false;
    let callTimer = null;
    let seconds = 0;

    const myId = '{{ $myId ?? "user_" . auth()->id() }}';
        const receiverId = '{{ $receiver->id ?? 0 }}';
        const urlParams = new URLSearchParams(window.location.search);
        const callRole = urlParams.get('role') || 'caller'; // 'caller' ya 'callee'

        console.log('📱 My Peer ID:', myId, '| Role:', callRole);
        console.log('📞 Receiver ID:', receiverId);

    function initPeer() {
        updateStatus('🔄 Connecting...', 'Connecting to server...');

        peer = new Peer(myId, {
            host: '0.peerjs.com',
            port: 443,
            path: '/',
            secure: true,
            config: {
                iceServers: [
                    { urls: 'stun:stun.l.google.com:19302' },
                    { urls: 'stun:stun1.l.google.com:19302' },
                    { urls: 'stun:stun2.l.google.com:19302' },
                    { urls: 'stun:stun3.l.google.com:19302' }
                ]
            },
            debug: 2
        });

       peer.on('open', function(id) {
            console.log('✅ Peer connected with ID:', id);
            updateStatus('✅ Connected', 'Ready to call');

            // 🔥 sirf CALLER outgoing call trigger kare
            if (callRole === 'caller' && receiverId) {
                setTimeout(startAudioCall, 1500);
            } else {
                updateStatus('🔔 Waiting...', 'Waiting to connect...');
            }
        });

        peer.on('call', function(incomingCall) {
            console.log('📞 Incoming peer stream from:', incomingCall.peer);
            updateStatus('🔄 Connecting...', 'Establishing call...');
            // 🔥 confirm() hataya — accept pehle hi ho chuka hai chat popup mein
            acceptCall(incomingCall);
        });

        peer.on('error', function(err) {
            console.error('❌ Peer error:', err);
            updateStatus('❌ Error', err.message);
            
            if (err.type === 'peer-unavailable') {
                updateStatus('🔄 Retrying...', 'Peer unavailable, retrying...');
                setTimeout(function() {
                    if (receiverId) {
                        startAudioCall();
                    }
                }, 2000);
            }
        });

        peer.on('disconnected', function() {
            console.log('🔴 Peer disconnected');
            updateStatus('🔴 Disconnected', 'Reconnecting...');
            setTimeout(function() { peer.reconnect(); }, 3000);
        });
    }

    function startAudioCall() {
        if (!receiverId) {
            updateStatus('❌ Error', 'No receiver found');
            return;
        }

        // 🔥 Receiver Peer ID - same pattern
        const receiverPeerId = 'user_' + receiverId;
        console.log('📞 Calling peer:', receiverPeerId);

        updateStatus('📞 Calling...', 'Ringing...');

        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(function(stream) {
                localStream = stream;
                call = peer.call(receiverPeerId, stream);
                
                if (!call) {
                    updateStatus('❌ Error', 'Call failed to initiate');
                    return;
                }
                
                call.on('stream', function(remoteStream) {
                    console.log('✅ Remote stream received');
                    updateStatus('🟢 Connected', 'Call in progress');
                    document.getElementById('callTimer').style.display = 'block';
                    startTimer();
                    
                    const audio = new Audio();
                    audio.srcObject = remoteStream;
                    audio.play();
                });

                call.on('close', function() {
                    endAudioCall();
                });

                call.on('error', function(err) {
                    console.error('❌ Call error:', err);
                    updateStatus('❌ Error', err.message);
                });
            })
            .catch(function(err) {
                console.error('❌ Media error:', err);
                updateStatus('❌ Error', err.message);
                alert('Could not access microphone. Please allow permissions.');
            });
    }

    function acceptCall(incomingCall) {
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(function(stream) {
                localStream = stream;
                incomingCall.answer(stream);
                call = incomingCall;
                
                call.on('stream', function(remoteStream) {
                    console.log('✅ Remote stream received');
                    updateStatus('🟢 Connected', 'Call in progress');
                    document.getElementById('callTimer').style.display = 'block';
                    startTimer();
                    
                    const audio = new Audio();
                    audio.srcObject = remoteStream;
                    audio.play();
                });

                call.on('close', function() {
                    endAudioCall();
                });
            })
            .catch(function(err) {
                updateStatus('❌ Error', err.message);
            });
    }

    function endAudioCall() {
        if (call) {
            call.close();
            call = null;
        }
        if (localStream) {
            localStream.getTracks().forEach(track => track.stop());
            localStream = null;
        }
        stopTimer();
        updateStatus('🔴 Call Ended', 'Call has ended');
        document.getElementById('callTimer').style.display = 'none';
        
        if (receiverId) {
            $.ajax({
                url: '{{ route("call.end") }}',
                method: 'POST',
                data: {
                    receiver_id: receiverId,
                    call_id: 'call_' + Date.now(),
                    _token: '{{ csrf_token() }}'
                },
                error: function() {}
            });
        }
        setTimeout(function() { window.close(); }, 3000);
    }

    function toggleMute() {
        if (localStream) {
            isMuted = !isMuted;
            localStream.getAudioTracks().forEach(track => track.enabled = !isMuted);
            const btn = event.target.closest('button');
            btn.innerHTML = isMuted ? '<i class="fas fa-microphone-slash"></i> Unmute' : '<i class="fas fa-microphone"></i> Mute';
        }
    }

    function toggleSpeaker() {
        isSpeaker = !isSpeaker;
        const btn = event.target.closest('button');
        btn.innerHTML = isSpeaker ? '<i class="fas fa-volume-off"></i> Speaker Off' : '<i class="fas fa-volume-up"></i> Speaker';
    }

    function startTimer() {
        seconds = 0;
        callTimer = setInterval(function() {
            seconds++;
            const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
            const secs = String(seconds % 60).padStart(2, '0');
            document.getElementById('timerDisplay').textContent = mins + ':' + secs;
        }, 1000);
    }

    function stopTimer() {
        if (callTimer) {
            clearInterval(callTimer);
            callTimer = null;
        }
    }

    function updateStatus(status, message) {
        document.getElementById('callStatus').textContent = status;
        document.getElementById('callStatusText').textContent = message || '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        initPeer();
    });

    window.addEventListener('beforeunload', function() {
        endAudioCall();
        if (peer) peer.destroy();
    });
</script>

<style>
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>
@endsection