<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// TODO::Implement ShouldQueue
class EmailVerificationOTP extends Notification // implements ShouldQueue
{
    use Queueable;

    /**
     * The OTP for email verification.
     *
     * @var int $otp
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
            ->subject('Welcome to ' . config('app.name') . ' - Email Verification Required')
            ->greeting('Welcome to ' . config('app.name') . '!')
            ->line('Thank you for signing up. To get started, we need to verify your email address.')
            ->line('Please use the One-Time Password (OTP) below to verify your email address:')
            ->line('**OTP: ' . $this->otp . '**') // Makes the OTP bold
            ->line('This OTP is valid for 10 minutes. If you did not sign up for an account, please ignore this email.')
            ->line('We’re excited to have you on board and hope you enjoy using our application!')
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
            'message' => 'Use this OTP to verify your email address.',
        ];
    }
}
