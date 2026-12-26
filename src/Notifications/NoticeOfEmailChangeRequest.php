<?php

namespace Typefoundry\LetterpressFilament\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

final class NoticeOfEmailChangeRequest extends \Filament\Auth\Notifications\NoticeOfEmailChangeRequest
{
    use BuiltByLetterpress;

    public function toMail(object $notifiable): MailMessage
    {
        return $this->build(parent::toMail($notifiable), 'action');
    }
}
