<?php

namespace Typefoundry\LetterpressFilament\Notifications;

final class VerifyEmailChange extends \Filament\Auth\Notifications\VerifyEmailChange
{
    use BuiltByLetterpress;

    public function toMail($notifiable): mixed
    {
        $message = parent::toMail($notifiable);

        return $this->build($message, 'action', ['title' => $message->actionText ?? null]);
    }
}
