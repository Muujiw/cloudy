<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OverStorage extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

    public $user;
    public function __construct($user)
    {
        $this->user = $user;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->greeting('Bonjour '.$this->user->name)
                    ->line('Votre espace de stockage utilisé est supérieur à votre espace de stockage disponible.')
                    ->line('Veuillez supprimer des fichiers ou passer à un abonnement supérieur sous peine de voir vos fichiers supprimés.')
                    ->action('Consulter mon compte', url('/dashboard'))
                    ->subject('Espace de stockage dépassé.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
