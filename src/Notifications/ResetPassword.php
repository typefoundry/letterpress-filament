<?php

namespace Typefoundry\LetterpressFilament\Notifications;

final class ResetPassword extends \Filament\Auth\Notifications\ResetPassword
{
    use BuiltByLetterpress;

    public function toMail($notifiable): mixed
    {
        $message = parent::toMail($notifiable);

        return $this->build($message, 'action', ['title' => $message->actionText ?? null]);
    }
}
