<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewDocumentNotification extends Notification
{
    use Queueable;

    public function __construct(public Document $document)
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
            'title' => $this->document->title,
            'message' => ($this->document->uploader?->name ?? 'An employee') . ' shared a new document: ' . $this->document->title,
            'category' => $this->document->category?->name ?? 'Documents',
            'actor' => $this->document->uploader?->name ?? 'Employee',
            'is_important' => false,
            'icon' => 'bi-folder2-open',
            'url' => route('documents.index', ['search' => $this->document->title]),
        ];
    }
}