<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LeadStageChanged extends Notification implements ShouldQueue
{
    use Queueable;

    protected $lead;
    protected $fromStage;
    protected $toStage;

    public function __construct($lead, $fromStage, $toStage)
    {
        $this->lead      = $lead;
        $this->fromStage = $fromStage;
        $this->toStage   = $toStage;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lead Stage Updated')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A lead stage has been updated.')
            ->line('Lead: ' . $this->lead->title)
            ->line('From Stage: ' . optional($this->fromStage)->name)
            ->line('To Stage: ' . $this->toStage->name)
            ->action(
                'View Lead',
                route('admin.leads.view', $this->lead->id)
            )
            ->line('This is an automated system notification.');
    }
}
