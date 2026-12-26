<?php

namespace Typefoundry\LetterpressFilament\Tests;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string $email
 */
final class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = [];
}
