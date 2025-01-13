<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// TODO::Implement ShouldQueue
class ResetPasswordOTP extends Notification  // implements ShouldQueue
{
    use Queueable;

    /**
     * The OTP for resetting the password.
     *
     * @var int
     */
    private int $otp;

    /**
     * Create a new notification instance.
     *
     * @param int $otp
     */
    public function __construct(int $otp)
    {
        $this->otp = $otp;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param object $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param object $notifiable
     * @return MailMessage
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Password Reset Request')
            ->greeting('Hello,')
            ->line('We received a request to reset your password.')
            ->line('Please use the One-Time Password (OTP) below to proceed with resetting your password:')
            ->line('**OTP: ' . $this->otp . '**') // Makes the OTP bold
            ->line('This OTP is valid for 10 minutes. If you did not request a password reset, you can safely ignore this email.')
            ->line('Thank you for using our application!')
            ->salutation('Best regards,')
            ->salutation(config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param object $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'otp' => $this->otp,
            'message' => 'Use this OTP to reset your password.',
        ];
    }
}
