<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceived extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

     public $receipt;
     
        public $session;
    public $user;
    public $retrievemeta;
    public function __construct($receipt, $session, $user, $retrieveproduct)
    {
        $this->receipt = $receipt;
        $this->session = $session;
        $this->user = $user;
        $this->retrievemeta = $retrieveproduct;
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
                    ->greeting('Bonjour ' . $this->user->name)
                    ->line('Merci d\'avoir souscrit à notre service.')
                    ->line('Vous pouvez télécharger votre reçu en cliquant sur le bouton ci-dessous.')
                    ->line('Votre nouveau espace de stockage est de ' . $this->retrievemeta->metadata->newstorage / 1000000 . ' Mo.')
                    ->action('Votre reçu', url($this->receipt))
                    ->line('Merci d\'utiliser notre service.')
                    ->subject('Votre abonnement a ' . $this->retrievemeta->name);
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
