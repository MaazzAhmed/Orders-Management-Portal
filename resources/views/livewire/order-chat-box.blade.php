<div>
    <style>
        .chat-attachment-img {
            width: 210px;
            max-height: 240px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            border: 1px solid #e5e7eb;
            cursor: pointer;
        }

        .chat-file-card {
            max-width: 260px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .chat-file-card i {
            font-size: 28px;
            color: #1DAA61;
        }

        .chat-file-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            line-height: 1.4;
            word-break: break-word;
        }

        .dele-btnu:hover i {
            color: #fff;
        }
    </style>
    <div class="card bg-white rounded-10 border border-white mb-4">
        <div>
            <div class="p-20 pb-0" style="border-bottom:2px solid #E0E0E0;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-12">
                    <h3>Order Chat</h3>
                    {{-- <small class="text-muted" wire:loading wire:target="pollMessages,send,uploads">
                        Syncing...
                    </small> --}}
                    @if ($isAdmin)
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-danger text-white dele-btnu p-2"
                            wire:click="confirmDeleteAllMessages">
                            <i class="material-symbols-outlined fs-16 align-middle me-1">delete</i>
                            All Messages
                        </button>
                    </div>
                    @endif
                </div>
            </div>

            {{-- MESSAGES LIST --}}
<div class="position-relative">

            <div id="order-chat-scroll-box" class="chat-body scroll-bar"
                style="max-height: 402px; padding: 0 !important; overflow-y:auto;">

                <div class="p-20 pb-0">
                    <ul class="p-0 mb-0 list-unstyled chat-reverse">
                        @forelse($messages as $chat)
                        @php
                        $isMine = (int) $chat->sender_id === (int) auth()->id();
                        $seenReceipts = $chat->seenReceipts ?? collect();
                        // Message text mein @mention highlight karo
                        $highlighted = $chat->message
                        ? preg_replace(
                        '/@(\w+)/',
                        '<span class="text-primary fw-semibold">@$1</span>',
                        e($chat->message),
                        )
                        : null;
                        @endphp

                        @if ($isMine)
                        {{-- MY MESSAGE --}}
                        <li class="mb-20 ps-0" id="chat-msg-{{ $chat->id }}">
                            <div class="d-flex text-end w-75 ms-auto">
                                <div class="flex-grow-1">

                                    {{-- REPLY PREVIEW (agar reply hai) --}}
                                    {{-- REPLY PREVIEW (mine) --}}
                                    @if ($chat->replyTo)
                                    <div class="mb-1 d-flex justify-content-end">
                                        <div class="reply-preview-clickable"
                                            data-target-id="{{ $chat->replyTo->id }}"
                                            style="background:#d0f0c0; border-left:3px solid #1DAA61; border-radius:6px; padding:5px 10px; max-width:90%; text-align:left; cursor:pointer;">
                                            <small class="fw-semibold text-success d-block">
                                                {{ optional($chat->replyTo->sender)->username ?? 'User' }}
                                            </small>
                                            <small class="text-muted">
                                                @if ($chat->replyTo->message)
                                                {{ \Illuminate\Support\Str::limit($chat->replyTo->message, 60) }}
                                                @else
                                                📎 Attachment
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                    @endif

                                    {{-- MESSAGE BUBBLE --}}
                                    @if ($chat->message)
                                    <div class="position-relative d-inline-block" style="max-width:100%;">
                                        {{-- REPLY BUTTON --}}
                                        <button type="button" class="btn btn-sm p-0 ms-1 reply-hover-btn"
                                            title="Reply" wire:click="setReply({{ $chat->id }})"
                                            style="background:transparent; border:none; opacity:0.5; vertical-align:top; margin-top:8px;">
                                            <i class="material-symbols-outlined fs-16">reply</i>
                                        </button>
                                        @if ($isAdmin)
                                        <button type="button"
                                            wire:click="confirmDeleteMessage({{ $chat->id }})"
                                            title="Delete"
                                            style="background:transparent; border:none; opacity:0.6; margin-top:8px;">
                                            <i
                                                class="material-symbols-outlined fs-16 text-danger">delete</i>
                                        </button>
                                        @endif
                                        <p class="lh-1-8 text-black fs-15 d-inline-block fw-light"
                                            style="background-color:#D9FDD3; padding: 10px 15px 10px 15px; border-radius: 10px 0 10px 10px; margin-bottom: 6px; text-align:left;">
                                            {!! $highlighted !!}
                                        </p>
                                    </div>
                                    @endif

                                    {{-- ATTACHMENTS --}}
                                    @if ($chat->attachments->count())
                                    <div class="mb-2 d-flex flex-column align-items-end gap-2">
                                        @foreach ($chat->attachments as $attachment)
                                        @php
                                        $fileUrl = $attachment->file_url ?: '#';
                                        $fileName =
                                        $attachment->file_name_user ?: $attachment->file_name;
                                        $ext = strtolower(
                                        pathinfo($fileName ?? '', PATHINFO_EXTENSION),
                                        );
                                        $isImage = in_array($ext, [
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'gif',
                                        'webp',
                                        ]);

                                        $driveId = null;
                                        if ($fileUrl && str_contains($fileUrl, '/d/')) {
                                        $driveId = \Illuminate\Support\Str::between(
                                        $fileUrl,
                                        '/d/',
                                        '/',
                                        );
                                        }

                                        $imageUrl = $driveId
                                        ? 'https://drive.google.com/thumbnail?id=' .
                                        $driveId .
                                        '&sz=w600'
                                        : $fileUrl;
                                        @endphp

                                        @if ($isImage)
                                        <a href="{{ $driveId ? 'https://drive.google.com/file/d/' . $driveId . '/preview' : $fileUrl }}"
                                            target="_blank"> <img src="{{ $imageUrl }}"
                                                class="chat-attachment-img"
                                                alt="{{ $fileName }}">
                                        </a>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank"
                                            class="chat-file-card">
                                            <i class="material-symbols-outlined">description</i>
                                            <span class="chat-file-name">{{ $fileName }}</span>
                                        </a>
                                        @endif
                                        @endforeach

                                        @if (!$chat->message)
                                        <button type="button"
                                            wire:click="setReply({{ $chat->id }})"
                                            style="background:transparent; border:none; opacity:0.5;"
                                            title="Reply">
                                            <i class="material-symbols-outlined fs-16">reply</i>
                                        </button>
                                        @endif
                                    </div>
                                    @endif

                                    {{-- TIME + SEEN --}}
                                    <div class="d-flex justify-content-end align-items-center gap-4">
                                        <span class="fs-13 d-block">
                                            {{ optional($chat->created_at)->format('h:i A') }}
                                        </span>
                                        @if ($seenReceipts->count())
                                        <ul class="p-0 mb-0 list-unstyled d-flex msg-ava-erev pe-3">
                                            @foreach ($seenReceipts as $receipt)
                                            <li style="margin-right: -13px;">
                                                <img src="{{ optional($receipt->receiver)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                                    class="rounded-circle border border-white border-2"
                                                    style="width: 32px; height: 32px; object-fit:cover;"
                                                    alt="{{ optional($receipt->receiver)->username ?? 'User' }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    data-bs-title="{{ optional($receipt->receiver)->username ?? 'User' }}">
                                            </li>
                                            @endforeach
                                        </ul>
                                        @else
                                        <small class="text-muted pe-2">Sent</small>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex-shrink-0 ms-10">
                                    <img src="{{ optional($chat->sender)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                        class="rounded-circle"
                                        style="width: 35px; height: 35px; object-fit:cover;"
                                        alt="{{ optional($chat->sender)->username ?? 'User' }}">
                                </div>
                            </div>
                        </li>
                        @else
                        {{-- OTHER'S MESSAGE --}}
                        <li class="mb-20 ps-0" id="chat-msg-{{ $chat->id }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <img src="{{ optional($chat->sender)->profile_image_url ?? asset('assets/images/default-avatar.png') }}"
                                        class="rounded-circle"
                                        style="width: 35px; height: 35px; object-fit:cover;"
                                        alt="{{ optional($chat->sender)->username ?? 'User' }}">
                                </div>

                                <div class="flex-grow-1 ms-10">
                                    <div class="mb-1">
                                        <small class="text-muted">
                                            {{ optional($chat->sender)->username ?? 'User' }}
                                        </small>
                                    </div>

                                    {{-- REPLY PREVIEW (others) --}}
                                    @if ($chat->replyTo)
                                    <div class="mb-1">
                                        <div class="reply-preview-clickable"
                                            data-target-id="{{ $chat->replyTo->id }}"
                                            style="background:#f0f0f0; border-left:3px solid #aaa; border-radius:6px; padding:5px 10px; max-width:90%; cursor:pointer;">
                                            <small class="fw-semibold d-block">
                                                {{ optional($chat->replyTo->sender)->username ?? 'User' }}
                                            </small>
                                            <small class="text-muted">
                                                @if ($chat->replyTo->message)
                                                {{ \Illuminate\Support\Str::limit($chat->replyTo->message, 60) }}
                                                @else
                                                📎 Attachment
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                    @endif

                                    {{-- MESSAGE BUBBLE --}}
                                    @if ($chat->message)
                                    <div class="d-flex align-items-start gap-1">
                                        <p class="lh-1-8 bg-light fs-15 d-inline-block bg-for-dark"
                                            style="padding: 10px 15px; border-radius: 0 10px 10px 10px; margin-bottom: 6px;">
                                            {!! $highlighted !!}
                                        </p>
                                        @if ($isAdmin)
                                        <button type="button"
                                            wire:click="confirmDeleteMessage({{ $chat->id }})"
                                            title="Delete"
                                            style="background:transparent; border:none; opacity:0.6; margin-top:8px;">
                                            <i
                                                class="material-symbols-outlined fs-16 text-danger">delete</i>
                                        </button>
                                        @endif
                                        {{-- REPLY BUTTON --}}
                                        <button type="button" class="btn btn-sm p-0 reply-hover-btn"
                                            title="Reply" wire:click="setReply({{ $chat->id }})"
                                            style="background:transparent; border:none; opacity:0.5; margin-top:8px;">
                                            <i class="material-symbols-outlined fs-16">reply</i>
                                        </button>
                                    </div>
                                    @endif

                                    {{-- ATTACHMENTS --}}
                                    @if ($chat->attachments->count())
                                    <div class="mb-2 d-flex flex-column align-items-start gap-2">
                                        @foreach ($chat->attachments as $attachment)
                                        @php
                                        $fileUrl = $attachment->file_url ?: '#';
                                        $fileName =
                                        $attachment->file_name_user ?: $attachment->file_name;
                                        $ext = strtolower(
                                        pathinfo($fileName ?? '', PATHINFO_EXTENSION),
                                        );
                                        $isImage = in_array($ext, [
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'gif',
                                        'webp',
                                        ]);

                                        $driveId = null;
                                        if ($fileUrl && str_contains($fileUrl, '/d/')) {
                                        $driveId = \Illuminate\Support\Str::between(
                                        $fileUrl,
                                        '/d/',
                                        '/',
                                        );
                                        }

                                        $imageUrl = $driveId
                                        ? 'https://drive.google.com/thumbnail?id=' .
                                        $driveId .
                                        '&sz=w600'
                                        : $fileUrl;
                                        @endphp

                                        @if ($isImage)
                                        <a href="{{ $driveId ? 'https://drive.google.com/file/d/' . $driveId . '/preview' : $fileUrl }}"
                                            target="_blank"> <img src="{{ $imageUrl }}"
                                                class="chat-attachment-img"
                                                alt="{{ $fileName }}">
                                        </a>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank"
                                            class="chat-file-card">
                                            <i class="material-symbols-outlined">description</i>
                                            <span
                                                class="chat-file-name">{{ $fileName }}</span>
                                        </a>
                                        @endif
                                        @endforeach

                                        @if (!$chat->message)
                                        <button type="button"
                                            wire:click="setReply({{ $chat->id }})"
                                            style="background:transparent; border:none; opacity:0.5;"
                                            title="Reply">
                                            <i class="material-symbols-outlined fs-16">reply</i>
                                        </button>
                                        @endif
                                    </div>
                                    @endif

                                    <span class="fs-13 d-block">
                                        {{ optional($chat->created_at)->format('h:i A') }}
                                    </span>
                                </div>
                            </div>
                        </li>
                        @endif
                        @empty
                        <li class="text-center text-muted py-4">
                            No chat messages yet.
                        </li>
                        @endforelse
                    </ul>


                </div>
                

            </div>
            {{-- Scroll to Bottom Button --}}
<div id="scroll-to-bottom-btn"
    style="position:absolute; bottom:70px; right:16px; z-index:9;">
                    <button onclick="scrollToBottom()"
                        style="background:#1DAA61; border:none; border-radius:50%; width:38px; height:38px; 
                   cursor:pointer; box-shadow:0 2px 8px rgba(0,0,0,0.25); 
                   display:flex; align-items:center; justify-content:center;"
                        title="Scroll to latest message">
                        <i class="material-symbols-outlined" style="color:#fff; font-size:20px; line-height:1;">keyboard_double_arrow_down</i>
                    </button>
                </div>
            </div>

            {{-- INPUT AREA --}}
            <div class="p-20 pt-0">
                @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @elseif (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif
                @error('message')
                <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror

                {{-- UPLOADS PREVIEW --}}
                @if ($uploads)
                <div class="mb-2">
                    @foreach ($uploads as $index => $upload)
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded mb-1">
                        <span>{{ $upload->getClientOriginalName() }}</span>
                        <button type="button" class="btn btn-sm btn-danger"
                            wire:click="removeUpload({{ $index }})">X</button>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- REPLY PREVIEW BAR --}}
                @if ($replyToPreview)
                <div class="d-flex align-items-center justify-content-between mb-2 px-3 py-2 rounded"
                    style="background:#f0fdf4; border-left:3px solid #1DAA61;">
                    <div>
                        <small class="fw-semibold text-success d-block">
                            Replying to {{ $replyToPreview['sender'] }}
                        </small>
                        <small class="text-muted">{{ $replyToPreview['message'] }}</small>
                    </div>
                    <button type="button" wire:click="cancelReply"
                        style="background:transparent; border:none; font-size:18px; color:#999;">&times;</button>
                </div>
                @endif

                @if ($canSendChat)
                <form wire:submit.prevent="send" class="position-relative z-1">
                    <label class="position-absolute top-15 btn btn-light p-0 m-0 z-2"
                        style="width: 42px; height: 42px; right: 50px !important; cursor:pointer; border:1px solid #CFD1D6">
                        <i class="material-symbols-outlined text-secondary"
                            style="line-height: 42px;">attach_file</i>
                        <input type="file" wire:model="uploads" style="display:none;" multiple>
                    </label>

                    <div class="position-relative">
                        <textarea id="chat-input-box" placeholder="Type a message... Use @ to mention" class="form-control"
                            wire:model.defer="message" cols="1" style="padding-right:85px;" autocomplete="off"></textarea>

                        {{-- @ MENTION DROPDOWN --}}
                        <div id="mention-dropdown" class="position-absolute bg-white border rounded shadow-sm"
                            style="display:none; bottom:100%; left:0; z-index:9999; min-width:200px; max-height:200px; overflow-y:auto;">
                            @foreach ($teamMembers as $member)
                            <div class="mention-item d-flex align-items-center gap-2 px-3 py-2"
                                style="cursor:pointer;" data-username="{{ $member['username'] }}"
                                onmouseover="this.style.background='#f0f0f0'"
                                onmouseout="this.style.background=''">
                                <img src="{{ $member['avatar'] }}" class="rounded-circle"
                                    style="width:28px; height:28px; object-fit:cover;"
                                    alt="{{ $member['username'] }}">
                                <span class="fs-14">{{ $member['username'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="border-0 btn p-0 position-absolute top-15 end-0"
                        style="width: 42px; height: 42px; background-color:#1DAA61;" wire:loading.attr="disabled"
                        wire:target="send,uploads">
                        <i class="material-symbols-outlined text-white" style="line-height: 42px;">send</i>
                    </button>
                </form>

                {{-- <small class="text-muted d-block mt-2" wire:loading wire:target="uploads">
                        Preparing attachment...
                    </small>
                    <small class="text-muted d-block mt-2" wire:loading wire:target="send">
                        Sending message...
                    </small> --}}
                @else
                <div class="alert alert-warning mb-0">
                    You can view this chat, but you do not have permission to send messages.
                </div>
                @endif
            </div>

        </div>
        <div wire:poll.3s="pollMessages" style="display:none;"></div>

    </div>

    @if ($isAdmin)
    <div wire:ignore.self class="modal fade" id="deleteSingleChatMessageModal" tabindex="-1"
        aria-labelledby="deleteSingleChatMessageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title fs-5" id="deleteSingleChatMessageModalLabel">Delete Message</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body text-start">
                    <p>Are you sure you want to delete this message?</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger text-white"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary text-white"
                        id="confirmDeleteSingleChatMessageBtn">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="deleteAllChatMessagesModal" tabindex="-1"
        aria-labelledby="deleteAllChatMessagesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title fs-5" id="deleteAllChatMessagesModalLabel">Delete All Messages</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body text-start">
                    <p>Are you sure you want to delete all chat messages for this order?</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger text-white"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary text-white"
                        id="confirmDeleteAllChatMessagesBtn">
                        Delete All
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener('livewire:init', function() {
            let deletingMessageId = null;

            Livewire.on('open-delete-message-modal', function(event) {
                deletingMessageId = event.messageId;

                const modalEl = document.getElementById('deleteSingleChatMessageModal');
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });

            Livewire.on('open-delete-all-chat-modal', function() {
                const modalEl = document.getElementById('deleteAllChatMessagesModal');
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });

            document.addEventListener('click', function(e) {
                if (e.target && e.target.id === 'confirmDeleteSingleChatMessageBtn') {
                    if (deletingMessageId) {
                        @this.call('deleteMessage', deletingMessageId);
                        deletingMessageId = null;
                    }

                    const modalEl = document.getElementById('deleteSingleChatMessageModal');
                    if (modalEl) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    }
                }

                if (e.target && e.target.id === 'confirmDeleteAllChatMessagesBtn') {
                    @this.call('deleteAllMessages');

                    const modalEl = document.getElementById('deleteAllChatMessagesModal');
                    if (modalEl) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    }
                }
            });
        });

        
    </script>



<!-- Order Chat script Scroll  -->

<script>
document.addEventListener('wheel', function (event) {
    const chatBox = event.target.closest('#order-chat-scroll-box');
    if (!chatBox) return;
    event.preventDefault();
    const speed = 1; // control sensitivity
    const targetScroll = chatBox.scrollTop - (event.deltaY * speed);
    smoothScroll(chatBox, targetScroll);
}, { passive: false });

function smoothScroll(el, target) {
    const duration = 150; // smoothness (increase = slower)
    const start = el.scrollTop;
    const change = target - start;
    let startTime = null;

    function animateScroll(currentTime) {
        if (!startTime) startTime = currentTime;

        const timeElapsed = currentTime - startTime;
        const progress = Math.min(timeElapsed / duration, 1);
        const ease = progress < 0.5
            ? 2 * progress * progress
            : -1 + (4 - 2 * progress) * progress;
        el.scrollTop = start + change * ease;
        if (timeElapsed < duration) {
            requestAnimationFrame(animateScroll);
        }
    }
    requestAnimationFrame(animateScroll);
}
</script>

<!-- Order Chat Scroll script end  -->


</div>