<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class NotificationsMenu extends Component
{
    #[Computed]
    public function unreadCount(): int
    {
        return auth()->user()?->unreadNotifications()->count() ?? 0;
    }

    /**
     * @return DatabaseNotificationCollection<int, DatabaseNotification>
     */
    #[Computed]
    public function notifications(): DatabaseNotificationCollection
    {
        return auth()->user()?->notifications()->limit(10)->get()
            ?? new DatabaseNotificationCollection;
    }

    public function markAsRead(string $id): void
    {
        auth()->user()?->notifications->where('id', $id)->first()?->markAsRead();
    }

    public function markAllAsRead(): void
    {
        auth()->user()?->unreadNotifications->markAsRead();
    }

    public function render(): View
    {
        return view('livewire.notifications-menu');
    }
}
