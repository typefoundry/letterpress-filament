<?php

namespace Typefoundry\LetterpressFilament\Notifications;

use Filament\Facades\Filament;
use Illuminate\Notifications\Messages\MailMessage;
use Typefoundry\LetterpressFilament\Brand;

/**
 * The message of Filament with its texts and its link as they are, in the view of this package.
 *
 * @internal
 */
trait BuiltByLetterpress
{
    /** The notification waits in the queue, and the worker has no current panel */
    public ?string $panelId = null;

    /**
     * @param array<string, mixed> $data
     */
    private function build(mixed $message, string $view, array $data = []): mixed
    {
        // toMailUsing() of the application gave its own view or a Mailable: it stays
        if (!$message instanceof MailMessage || null !== $message->view || 'notifications::email' !== $message->markdown) {
            return $message;
        }
        $panel = Filament::getPanel($this->panelId);

        // The panel was removed while the notification waited: the email of Laravel
        return null === $panel ? $message : $message->view('letterpress-filament::'.$view, $data + ['brand' => Brand::of($panel)]);
    }
}
