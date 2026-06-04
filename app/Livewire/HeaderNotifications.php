<?php

namespace App\Livewire;

use Livewire\Component;

class HeaderNotifications extends Component
{
    public $lastUnreadCount = 0;

    public function mount()
    {
        $this->lastUnreadCount = auth()->user()->unreadNotifications()->count();
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function clearAll()
    {
        auth()->user()->notifications()->delete();
    }

    public function render()
    {
        $unreadCount = auth()->user()->unreadNotifications()->count();

        if ($unreadCount > $this->lastUnreadCount) {
            $latest = auth()->user()->unreadNotifications()->latest()->first();

            $this->dispatch('new-system-notification', [
                'title' => 'New Notification',
                'message' => $latest?->data['message'] ?? 'You have a new notification.',
                'url' => $latest?->data['url'] ?? '#',
            ]);
        }

        $this->lastUnreadCount = $unreadCount;

        return view('livewire.header-notifications', [
            'notifications' => auth()->user()->notifications()->latest()->take(10)->get(),
            'unreadCount' => $unreadCount,
        ]);
    }
}
