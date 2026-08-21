<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * @param  User|Collection<int, User>|iterable<User>  $recipients
     */
    public function send(
        User|iterable $recipients,
        string $title,
        string $body,
        string $severity = 'info',
        ?string $url = null,
    ): void {
        $users = $recipients instanceof User ? collect([$recipients]) : collect($recipients);

        foreach ($users->unique('id') as $user) {
            $user->notify(new SystemAlertNotification(
                title: $title,
                body: $body,
                severity: $severity,
                url: $url,
            ));
        }
    }
}
