<div class="dropdown notifications noti" wire:poll.5s.keep-alive> <button
        class="btn btn-secondary border-0 p-0 position-relative" type="button" data-bs-toggle="dropdown"
        aria-expanded="false">
        <span class="material-symbols-outlined">notifications</span>

        @if ($unreadCount > 0)
            <span class="count">{{ $unreadCount }}</span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-lg p-0 border-0 dropdown-menu-end" wire:ignore.self>
        <div class="d-flex justify-content-between align-items-center title">
            <span class="fw-medium fs-16 text-secondary">
                Notifications
                <span class="fw-normal text-body fs-16">({{ $unreadCount }})</span>
            </span>

            <button type="button" wire:click="clearAll"
                class="p-0 m-0 bg-transparent border-0 fs-15 text-primary fw-medium">
                Clear All
            </button>
        </div>

        <div style="max-height: 300px; overflow-y: auto; overflow-x: hidden;">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = is_null($notification->read_at);
                @endphp

                <div class="notification-menu {{ $isUnread ? 'unseen' : '' }}">
                    <a href="{{ $data['url'] ?? '#' }}" wire:click="markAsRead('{{ $notification->id }}')"
                        class="dropdown-item">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i
                                    class="{{ $data['icon'] ?? 'ri-notification-3-line' }} text-{{ $data['color'] ?? 'primary' }}"></i>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <p class="fs-16 fw-medium text-secondary mb-1">
                                    {{ $data['message'] ?? 'New notification' }}
                                </p>

                                <span class="fs-14 fw-medium">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="p-3 text-center text-muted">
                    No notifications found.
                </div>
            @endforelse
        </div>

        <a href="{{ route('notifications.index') }}" class="dropdown-item text-center text-primary d-block view-all fw-medium rounded-bottom-3">
            <span>See All Notifications</span>
        </a>
    </div>
</div>
