<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ForgetPassword extends Notification
{
    use Queueable;
     protected $token , $guard;
    /**
     * Create a new notification instance.
     */
    public function __construct(string $token ,string $guard)
    {
        $this->token=$token;
        $this->guard=$guard;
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
    $url = url("/{$this->guard}/resetPassword/{$this->token}?email=" . urlencode($notifiable->email));

    return (new MailMessage)
        ->subject('Password Reset - FreelanGo') // Email subject
        ->greeting('Hello ' . $notifiable->name . ',') // Personalized greeting
        ->line('We received a request to reset your password for your FreelanGo account.') // Intro text
        ->line('Click the button below to reset your password.') 
        ->action('Reset Password', $url) // Button with link
        ->line('If you did not request a password reset, you can safely ignore this email.') 
        ->salutation('Regards,<br>FreelanGo Team'); // Email signature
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
