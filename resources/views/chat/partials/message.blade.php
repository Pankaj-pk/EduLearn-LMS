@php
    $isSent       = $msg->sender_id == auth()->id();
    $senderName   = $msg->sender->name ?? 'Unknown';
    $senderRole   = $msg->sender->role ?? 'user';
    $senderAvatar = $msg->sender->avatar_url ?? asset('assets/images/default-avatar.svg');
    $msgTime      = $msg->created_at->format('h:i A');
    $parentMsg    = $msg->parent;
    $attachments  = $msg->relationLoaded('attachments') ? $msg->attachments : collect();
    $roleLabel    = ['admin'=>'Admin','instructor'=>'Instructor','student'=>'Student'][$senderRole] ?? '';
    $fmtText      = $msg->message ? nl2br(e($msg->message)) : '';
@endphp

<div class="cmsg-wrapper {{ $isSent ? 'cmsg-sent' : 'cmsg-received' }}" data-id="{{ $msg->id }}">

    {{-- Hover actions --}}
    <div class="cmsg-actions">
        @if($isSent)
            <button onclick="editMsg({{ $msg->id }},`{{ addslashes($msg->message) }}`)">
                <i class="fas fa-edit"></i> Edit
            </button>
            <button class="del" onclick="deleteMsg({{ $msg->id }})">
                <i class="fas fa-trash"></i> Delete
            </button>
        @endif
        <button onclick="replyMsg({{ $msg->id }},'{{ addslashes($senderName) }}',`{{ addslashes(Str::limit($msg->message??'',50)) }}`)">
            <i class="fas fa-reply"></i> Reply
        </button>
    </div>

    {{-- Bubble --}}
    <div class="cmsg-bubble {{ $isSent ? 'cmsg-sent-bubble' : 'cmsg-recv-bubble' }}">

        {{-- Sender row --}}
        <div class="cmsg-who">
            <img src="{{ $senderAvatar }}" class="cmsg-av" alt="">
            <span class="cmsg-name">{{ $senderName }}</span>
            <span class="cmsg-role">({{ $roleLabel }})</span>
            @if($isSent)<span class="cmsg-you">(You)</span>@endif
        </div>

        {{-- Reply quote --}}
        @if($parentMsg)
        <div class="cmsg-quote">
            <i class="fas fa-reply"></i>
            <strong>{{ $parentMsg->sender->name ?? '?' }}</strong>:
            {{ Str::limit($parentMsg->message ?? '', 50) }}
        </div>
        @endif

        {{-- Text --}}
        @if($msg->message)
        <div class="cmsg-txt">{!! $fmtText !!}</div>
        @endif

        {{-- Attachments --}}
        @if($attachments->isNotEmpty())
        <div class="cmsg-atts">
            @foreach($attachments as $att)
            @php
                $url     = asset('storage/' . $att->file_path);
                $dlUrl   = route('chat.download', $att->id);
                $ext     = strtolower($att->file_extension);
                $isImg   = in_array($ext, ['jpg','jpeg','png','gif','webp','svg']);
                $icons   = ['pdf'=>['fa-file-pdf','#e74c3c'],'doc'=>['fa-file-word','#2980b9'],'docx'=>['fa-file-word','#2980b9'],'xls'=>['fa-file-excel','#27ae60'],'xlsx'=>['fa-file-excel','#27ae60'],'csv'=>['fa-file-csv','#27ae60'],'txt'=>['fa-file-alt','#7f8c8d'],'zip'=>['fa-file-archive','#8e44ad'],'rar'=>['fa-file-archive','#8e44ad'],'mp4'=>['fa-file-video','#e67e22'],'mp3'=>['fa-file-audio','#1abc9c']];
                [$ico,$col] = $icons[$ext] ?? ['fa-file','#95a5a6'];
                $fs  = $att->file_size;
                $fsz = $fs<1024 ? $fs.' B' : ($fs<1048576 ? round($fs/1024,1).' KB' : round($fs/1048576,1).' MB');
            @endphp

            @if($isImg)
                {{-- Image --}}
                <div class="cmsg-img-box" onclick="cmsgLbOpen('{{ $url }}','{{ addslashes($att->file_name) }}')" title="{{ $att->file_name }}">
                    <img src="{{ $url }}" alt="{{ $att->file_name }}" class="cmsg-img"
                         onerror="this.parentElement.classList.add('broken');this.remove();">
                    <div class="cmsg-img-broken-msg"><i class="fas fa-image"></i> {{ $att->file_name }}</div>
                </div>
                <a href="{{ $dlUrl }}" class="cmsg-dl-img {{ $isSent?'sent':'recv' }}">
                    <i class="fas fa-download"></i> Download
                </a>

            @else
                {{-- File card --}}
                <div class="cmsg-file {{ $isSent?'cmsg-file-s':'cmsg-file-r' }}">
                    <i class="fas {{ $ico }} cmsg-ficon" style="color:{{ $col }};"></i>
                    <div class="cmsg-finfo">
                        <span class="cmsg-fname" title="{{ $att->file_name }}">{{ Str::limit($att->file_name,24) }}</span>
                        <span class="cmsg-fsize">{{ $fsz }}</span>
                    </div>
                    <a href="{{ $dlUrl }}" class="cmsg-fdl {{ $isSent?'s':'r' }}" title="Download">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
            @endif
            @endforeach
        </div>
        @endif

        {{-- Time / status --}}
        <div class="cmsg-time">
            <span>{{ $msgTime }}</span>
            @if($msg->is_edited)<span>(edited)</span>@endif
            @if($isSent)
                @if($msg->is_read)
                    <span><i class="fas fa-check-double"></i> read</span>
                @else
                    <span><i class="fas fa-check"></i> sent</span>
                @endif
            @endif
        </div>
    </div>
</div>