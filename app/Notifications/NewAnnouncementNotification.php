<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAnnouncementNotification extends Notification
{
    use Queueable;

    public function __construct(public Announcement $announcement)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->announcement->title,
            'message' => ($this->announcement->is_important ? 'Important notice: ' : 'New announcement: ') . $this->announcement->title,
            'category' => $this->announcement->category?->name ?? 'General',
            'actor' => $this->announcement->author?->name ?? 'Administrator',
            'is_important' => (bool) $this->announcement->is_important,
            'icon' => 'bi-megaphone-fill',
            'url' => route('announcements.show', $this->announcement),
        ];
    }
}