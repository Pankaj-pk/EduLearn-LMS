@extends('layouts.student')
@section('title', 'Video Call')

@section('content')
<div style="padding:20px; min-height:100vh; background:#f0f2f5;">
    <div style="max-width:900px; margin:0 auto;">
        
        {{-- Header --}}
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
            <div>
                <h4 style="font-weight:800; margin:0;"><i class="fas fa-video text-primary me-2"></i>Video Call</h4>
                <p style="color:#6c757d; margin:4px 0 0; font-size:14px;">
                    @if($receiver)
                        Calling <strong>{{ $receiver->name }}</strong>
                    @else
                        Start a video call
                    @endif
                </p>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <span id="connectionStatus" style="padding:4px 16px; border-radius:50px; font-size:12px; background:#FFF8E1; color:#F57F17;">
                    <i class="fas fa-circle" style="font-size:8px;"></i> Connecting...
                </span>
                <a href="{{ route('chat.index') }}" class="btn btn-light" style="border-radius:10px;">
                    <i class="fas fa-arrow-left"></i> Back to Chat
                </a>
            </div>
        </div>

        {{-- Video Grid --}}
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:20px;">
            {{-- Local Video --}}
            <div style="position:relative; background:#1a1a2e; border-radius:16px; overflow:hidden; min-height:350px;">
                <video id="localVideo" autoplay muted playsinline style="width:100%; height:100%; object-fit:cover;"></video>
                <div style="position:absolute; bottom:12px; left:12px; display:flex; align-items:center; gap:8px;">
                    <span style="background:rgba(0,0,0,0.6); color:#fff; padding:4px 12px; border-radius:20px; font-size:12px;">
                        <i class="fas fa-user"></i> You
                    </span>
                    <span id="localStatus" style="background:rgba(0,0,0,0.6); color:#4CAF50; padding:4px 12px; border-radius:20px; font-size:11px;">
                        <i class="fas fa-circle" style="font-size:8px;"></i> Live
                    </span>
                </div>
            </div>

            {{-- Remote Video --}}
            <div style="position:relative; background:#1a1a2e; border-radius:16px; overflow:hidden; min-height:350px;">
                <video id="remoteVideo" autoplay playsinline style="width:100%; height:100%; object-fit:cover;"></video>
                <div style="position:absolute; bottom:12px; left:12px; display:flex; align-items:center; gap:8px;">
                    <span id="remoteName" style="background:rgba(0,0,0,0.6); color:#fff; padding:4px 12px; border-radius:20px; font-size:12px;">
                        <i class="fas fa-user"></i> 
                        @if($receiver)
                            {{ $receiver->name }}
                        @else
                            Waiting...
                        @endif
                    </span>
                    <span id="remoteStatus" style="background:rgba(0,0,0,0.6); color:#FFC107; padding:4px 12px; border-radius:20px; font-size:11px;">
                        <i class="fas fa-circle" style="font-size:8px;"></i> Connecting...
                    </span>
                </div>
                <div id="remoteAvatar" style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); color:#fff; font-size:64px; opacity:0.3;">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
        </div>

        {{-- Controls --}}
        <div style="display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; justify-content:center; background:#fff; padding:16px 24px; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0;">
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button id="endCallBtn" onclick="endVideoCall()" style="padding:10px 24px; background:#dc3545; color:#fff; border:none; border-radius:10px; font-weight:600; cursor:pointer;">
                    <i class="fas fa-phone-slash"></i> End
                </button>
                <button onclick="toggleMuteVideo()" style="padding:10px 24px; background:#ffc107; color:#333; border:none; border-radius:10px; font-weight:600; cursor:pointer;">
                    <i class="fas fa-microphone"></i> Mute
                </button>
                <button onclick="toggleVideo()" style="padding:10px 24px; background:#6C3EF4; color:#fff; border:none; border-radius:10px; font-weight:600; cursor:pointer;">
                    <i class="fas fa-video"></i> Camera
                </button>
                <button onclick="toggleScreenShare()" style="padding:10px 24px; background:#17a2b8; color:#fff; border:none; border-radius:10px; font-weight:600; cursor:pointer;">
                    <i class="fas fa-desktop"></i> Share
                </button>
            </div>
        </div>

        {{-- Call Timer --}}
        <div id="callTimer" style="text-align:center; margin-top:16px; font-size:14px; color:#6c757d; display:none;">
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
    let isVideoOff = false;
    let isScreenSharing = false;
    let callTimer = null;
    let seconds = 0;

    // 🔥 Simple user ID with prefix
const myId = '{{ $myId ?? "user_" . auth()->id() }}';
    const receiverId = '{{ $receiver->id ?? 0 }}';
    const urlParams = new URLSearchParams(window.location.search);
    const callRole = urlParams.get('role') || 'caller';

    console.log('📱 My Peer ID:', myId, '| Role:', callRole);
    console.log('📞 Receiver ID:', receiverId);

    function initPeer() {
        updateStatus('connecting', 'Connecting...');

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
            updateStatus('connected', '✅ Connected');

            if (callRole === 'caller' && receiverId) {
                setTimeout(startVideoCall, 1500);
            } else {    
                updateStatus('incoming', '🔔 Waiting to connect...');
            }
        });

        peer.on('call', function(incomingCall) {
            console.log('📞 Incoming peer stream from:', incomingCall.peer);
            updateStatus('connecting', '🔄 Establishing call...');
            acceptVideoCall(incomingCall);
        });

        peer.on('error', function(err) {
            console.error('❌ Peer error:', err);
            updateStatus('error', '❌ Error: ' + err.message);
            
            if (err.type === 'peer-unavailable') {
                updateStatus('retry', '🔄 Retrying...');
                setTimeout(function() {
                    if (receiverId) {
                        startVideoCall();
                    }
                }, 2000);
            }
        });

        peer.on('disconnected', function() {
            updateStatus('disconnected', '🔴 Disconnected');
            setTimeout(function() { peer.reconnect(); }, 3000);
        });
    }

    function startVideoCall() {
        if (!receiverId) {
            updateStatus('error', '❌ No receiver found');
            return;
        }

        const receiverPeerId = 'user_' + receiverId;
        console.log('📞 Calling peer:', receiverPeerId);

        updateStatus('calling', '📞 Calling...');

        navigator.mediaDevices.getUserMedia({ video: true, audio: true })
            .then(function(stream) {
                localStream = stream;
                document.getElementById('localVideo').srcObject = stream;
                call = peer.call(receiverPeerId, stream);
                
                if (!call) {
                    updateStatus('error', '❌ Call failed');
                    return;
                }
                
                call.on('stream', function(remoteStream) {
                    document.getElementById('remoteVideo').srcObject = remoteStream;
                    document.getElementById('remoteAvatar').style.display = 'none';
                    updateStatus('connected', '🟢 Call in progress');
                    document.getElementById('callTimer').style.display = 'block';
                    startTimer();
                });

                call.on('close', function() {
                    endVideoCall();
                });

                call.on('error', function(err) {
                    console.error('❌ Call error:', err);
                    updateStatus('error', '❌ ' + err.message);
                });
            })
            .catch(function(err) {
                console.error('❌ Media error:', err);
                updateStatus('error', '❌ ' + err.message);
                alert('Could not access camera/microphone. Please allow permissions.');
            });
    }

    function acceptVideoCall(incomingCall) {
        navigator.mediaDevices.getUserMedia({ video: true, audio: true })
            .then(function(stream) {
                localStream = stream;
                document.getElementById('localVideo').srcObject = stream;
                incomingCall.answer(stream);
                call = incomingCall;
                
                call.on('stream', function(remoteStream) {
                    document.getElementById('remoteVideo').srcObject = remoteStream;
                    document.getElementById('remoteAvatar').style.display = 'none';
                    updateStatus('connected', '🟢 Call in progress');
                    document.getElementById('callTimer').style.display = 'block';
                    startTimer();
                });

                call.on('close', function() {
                    endVideoCall();
                });
            })
            .catch(function(err) {
                updateStatus('error', '❌ ' + err.message);
            });
    }

    function endVideoCall() {
        if (call) {
            call.close();
            call = null;
        }
        if (localStream) {
            localStream.getTracks().forEach(track => track.stop());
            localStream = null;
        }
        document.getElementById('localVideo').srcObject = null;
        document.getElementById('remoteVideo').srcObject = null;
        document.getElementById('remoteAvatar').style.display = 'block';
        stopTimer();
        document.getElementById('callTimer').style.display = 'none';
        updateStatus('idle', '🔴 Call ended');
        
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

    function toggleMuteVideo() {
        if (localStream) {
            isMuted = !isMuted;
            localStream.getAudioTracks().forEach(track => track.enabled = !isMuted);
            const btn = event.target.closest('button');
            btn.innerHTML = isMuted ? '<i class="fas fa-microphone-slash"></i> Unmute' : '<i class="fas fa-microphone"></i> Mute';
        }
    }

    function toggleVideo() {
        if (localStream) {
            isVideoOff = !isVideoOff;
            localStream.getVideoTracks().forEach(track => track.enabled = !isVideoOff);
            const btn = event.target.closest('button');
            btn.innerHTML = isVideoOff ? '<i class="fas fa-video-slash"></i> Camera Off' : '<i class="fas fa-video"></i> Camera';
            btn.style.background = isVideoOff ? '#dc3545' : '#6C3EF4';
        }
    }

    function toggleScreenShare() {
        if (isScreenSharing) {
            isScreenSharing = false;
            const btn = event.target.closest('button');
            btn.innerHTML = '<i class="fas fa-desktop"></i> Share';
            btn.style.background = '#17a2b8';
            
            navigator.mediaDevices.getUserMedia({ video: true, audio: true })
                .then(function(stream) {
                    localStream = stream;
                    document.getElementById('localVideo').srcObject = stream;
                    if (call) {
                        const videoTrack = stream.getVideoTracks()[0];
                        const sender = call.peerConnection.getSenders().find(s => s.track && s.track.kind === 'video');
                        if (sender) sender.replaceTrack(videoTrack);
                    }
                });
            return;
        }

        navigator.mediaDevices.getDisplayMedia({ video: true })
            .then(function(screenStream) {
                isScreenSharing = true;
                const btn = event.target.closest('button');
                btn.innerHTML = '<i class="fas fa-desktop"></i> Stop Sharing';
                btn.style.background = '#dc3545';
                
                if (call) {
                    const videoTrack = screenStream.getVideoTracks()[0];
                    const sender = call.peerConnection.getSenders().find(s => s.track && s.track.kind === 'video');
                    if (sender) sender.replaceTrack(videoTrack);
                }
                
                document.getElementById('localVideo').srcObject = screenStream;
                
                screenStream.getVideoTracks()[0].onended = function() {
                    isScreenSharing = false;
                    const btn = document.querySelector('button[onclick="toggleScreenShare()"]');
                    if (btn) {
                        btn.innerHTML = '<i class="fas fa-desktop"></i> Share';
                        btn.style.background = '#17a2b8';
                    }
                    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
                        .then(function(stream) {
                            localStream = stream;
                            document.getElementById('localVideo').srcObject = stream;
                            if (call) {
                                const videoTrack = stream.getVideoTracks()[0];
                                const sender = call.peerConnection.getSenders().find(s => s.track && s.track.kind === 'video');
                                if (sender) sender.replaceTrack(videoTrack);
                            }
                        });
                };
            })
            .catch(function(err) {
                alert('Screen sharing cancelled or not supported');
            });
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
        const statusEl = document.getElementById('connectionStatus');
        if (status === 'connected') {
            statusEl.innerHTML = '<i class="fas fa-circle" style="color:#4CAF50; font-size:8px;"></i> ' + message;
            statusEl.style.background = '#E8F5E9';
            statusEl.style.color = '#2E7D32';
        } else if (status === 'calling' || status === 'incoming') {
            statusEl.innerHTML = '<i class="fas fa-circle" style="color:#FFC107; font-size:8px;"></i> ' + message;
            statusEl.style.background = '#FFF8E1';
            statusEl.style.color = '#F57F17';
        } else if (status === 'error') {
            statusEl.innerHTML = '<i class="fas fa-exclamation-circle" style="color:#dc3545; font-size:8px;"></i> ' + message;
            statusEl.style.background = '#FFEBEE';
            statusEl.style.color = '#C62828';
        } else {
            statusEl.innerHTML = '<i class="fas fa-circle" style="color:#999; font-size:8px;"></i> ' + message;
            statusEl.style.background = '#f0f0f0';
            statusEl.style.color = '#666';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        initPeer();
    });

    window.addEventListener('beforeunload', function() {
        endVideoCall();
        if (peer) peer.destroy();
    });
</script>

<style>
    video {
        background: #1a1a2e;
    }
    video::-webkit-media-controls {
        display: none;
    }
    #remoteAvatar {
        display: block;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>
@endsection