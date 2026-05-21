<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginAlert extends Notification
{
    use Queueable;

    protected $ip;
    protected $device;
    protected $time;

    /**
     * Create a new notification instance.
     */
    public function __construct($ip, $device)
    {
        $this->ip = $ip;
        $this->device = $device;
        $this->time = now();
    }

    /**
     * Delivery channels
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Email content
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Vigilant Eye Security Alert')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new login to your **Vigilant Eye Surveillance System** account was detected.')
            ->line('Here are the login details:')
            ->line('Login Time: ' . $this->time)
            ->line('IP Address: ' . $this->ip)
            ->line('Device / Browser: ' . $this->device)
            ->line('If this was you, no further action is required.')
            ->line('If you did not recognize this activity, please secure your account immediately.')
            ->action('Go to Dashboard', url('/dashboard'))
            ->line('Thank you for using Vigilant Eye.')
            ->salutation('Security Team - Vigilant Eye');
    }

    /**
     * Array version
     */
    public function toArray(object $notifiable): array
    {
        return [
            'ip' => $this->ip,
            'device' => $this->device,
            'time' => $this->time,
        ];
    }
}