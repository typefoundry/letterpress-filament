<?php

namespace Typefoundry\LetterpressFilament\Notifications;

final class VerifyEmail extends \Filament\Auth\Notifications\VerifyEmail
{
    use BuiltByLetterpress;

    public function toMail($notifiable): mixed
    {
        $message = parent::toMail($notifiable);

        return $this->build($message, 'action', ['title' => $message->actionText ?? null]);
    }
}
