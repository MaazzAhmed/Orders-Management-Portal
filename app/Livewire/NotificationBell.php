<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public int $unreadCount = 0;
    public array $notifications = [];
    public bool $showDropdown = false;

    // Polling interval: refresh every 10 seconds (no Pusher needed)
    protected $polling = true;

    public function mount(): void
    {
        $this->loadNotifications();
    }

    /**
     * Called every 10s by Livewire polling wire:poll
     */
    public function refreshNotifications(): void
    {
        $previousCount = $this->unreadCount;
        $this->loadNotifications();

        // If new notifications arrived, dispatch browser event to play sound
        if ($this->unreadCount > $previousCount) {
            $this->dispatch('new-notification-arrived');
        }
    }

    public function loadNotifications(): void
    {
        $user = Auth::user();

        $dbNotifications = $user->notifications()
            ->latest()
            ->take(20)
            ->get();

        $this->unreadCount = $user->unreadNotifications()->count();

        $this->notifications = $dbNotifications->map(function ($n) {
            return [
                'id'          => $n->id,
                'type'        => $n->data['type'] ?? 'general',
                'message'     => $n->data['message'] ?? '',
                'url'         => $n->data['url'] ?? '#',
                'icon'        => $n->data['icon'] ?? 'ri-notification-line',
                'color'       => $n->data['color'] ?? 'primary',
                'sound'       => $n->data['sound'] ?? false,
                'read'        => !is_null($n->read_at),
                'time'        => $n->created_at->diffForHumans(),
                'order_ref'   => $n->data['order_ref'] ?? null,
                'order_title' => $n->data['order_title'] ?? null,
            ];
        })->toArray();
    }

    public function markAsRead(string $notificationId): void
    {
        Auth::user()
            ->notifications()
            ->where('id', $notificationId)
            ->first()
            ?->markAsRead();

        $this->loadNotifications();
    }

    public function markAllRead(): void
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->loadNotifications();
    }

    public function toggleDropdown(): void
    {
        $this->showDropdown = !$this->showDropdown;

        if ($this->showDropdown) {
            $this->loadNotifications();
        }
    }

    public function render()
    {
        return view('livewire.notification-bell');
    }
}