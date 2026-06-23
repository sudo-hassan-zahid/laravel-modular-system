<?php

namespace Modules\Notifications\Services;

use Illuminate\Support\Facades\Log;
use Modules\Notifications\Contracts\Notifier;

class LogNotifier implements Notifier
{
    public function send(string $channel, string $recipient, string $message): void
    {
        Log::info('Notification dispatched', [
            'channel' => $channel,
            'recipient' => $recipient,
            'message' => $message,
        ]);
    }
}
