<div class="dropdown notifications noti messages">
    <div wire:poll.5s.keep-alive> <button class="btn btn-secondary border-0 p-0 position-relative" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <span class="material-symbols-outlined">mail</span>

            @if ($unreadCount > 0)
                <span class="count bg-primary">{{ $unreadCount }}</span>
            @endif
        </button>

        <div class="dropdown-menu dropdown-lg p-0 border-0 dropdown-menu-end" wire:ignore.self>
            <div class="d-flex justify-content-between align-items-center title">
                <span class="fw-medium fs-16 text-secondary">
                    Messages
                    <span class="fw-normal text-body fs-16">({{ $unreadCount }})</span>
                </span>

                <button type="button" wire:click="markAllAsRead"
                    class="p-0 m-0 bg-transparent border-0 fs-15 text-primary fw-medium">
                    Mark all as read
                </button>
            </div>

            <div style="max-height: 300px; overflow-y: auto; overflow-x: hidden;">
                @forelse ($notifications as $notification)
                    @php
                        $isUnread = (int) $notification->is_seen === 0;
                        $url = route('orders.show', $notification->order_id);
                    @endphp

                    <div class="notification-menu {{ $isUnread ? 'unseen' : '' }}">
                        <a href="{{ $url }}" wire:click="markAsRead({{ $notification->id }})"
                            class="dropdown-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('assets/images/default-avatar.png') }}" class="rounded-circle"
                                        style="width: 44px; height: 44px; object-fit: cover;" alt="user">
                                </div>

                                <div class="flex-grow-1 ms-10">
                                    <p class="fs-16 fw-medium text-secondary mb-2">
                                        {{ $notification->sender_name ?? 'User' }}
                                        <span class="fs-14 fw-normal text-body ms-2">
                                            {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                        </span>
                                    </p>

                                    <span class="fs-14-5 fw-medium d-inline-block" style="line-height: 1.4;">
                                        New message in {{ $notification->order_ref ?? 'Order' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="p-3 text-center text-muted">
                        No chat notifications found.
                    </div>
                @endforelse
            </div>

            <a href="{{ route('chat.notifications.index') }}"
                class="dropdown-item text-center text-primary d-block view-all fw-medium rounded-bottom-3">
                <span>See All Messages</span>
            </a>
        </div>
    </div>

</div>
