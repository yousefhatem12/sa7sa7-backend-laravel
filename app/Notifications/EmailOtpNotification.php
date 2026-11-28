<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailOtpNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $otpCode,
        public readonly int $expiresInMinutes = 10,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = $notifiable->name ?? 'عميلنا العزيز';

        return (new MailMessage)
            ->subject('رمز التحقق من البريد الإلكتروني - صحصح ERP')
            ->greeting("مرحباً {$name}،")
            ->line('شكراً لتسجيلك في منظومة صحصح السحابية.')
            ->line("رمز التحقق الخاص بك هو: {$this->otpCode}")
            ->line("صلاحية الرمز {$this->expiresInMinutes} دقائق فقط، ولا تشاركه مع أي شخص.")
            ->salutation('مع تحيات فريق صحصح ERP');
    }
}
