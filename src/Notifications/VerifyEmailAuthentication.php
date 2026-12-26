<?php

namespace Typefoundry\LetterpressFilament\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

final class VerifyEmailAuthentication extends \Filament\Auth\MultiFactor\Email\Notifications\VerifyEmailAuthentication
{
    use BuiltByLetterpress;

    public function toMail(object $notifiable): MailMessage
    {
        return $this->build(parent::toMail($notifiable), 'code', ['code' => $this->code]);
    }
}
