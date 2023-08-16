<?php

namespace App\Notifications;

use Spatie\Backup\Notifications\Notifiable as BaseNotifiable;
use App\Models\User;

class CustomBackupNotifiable extends BaseNotifiable
{
    public function routeNotificationForMail(): string | array
    {
        return User::getBackupUserEmails();
    }
}
