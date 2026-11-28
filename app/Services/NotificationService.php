<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Throwable;

class NotificationService
{
    public function send(?User $user, Notification $notification): void
    {
        if (! $user) {
            return;
        }

        try {
            $user->notify($notification);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
