<?php

namespace Modules\Notifications\Contracts;

interface Notifier
{
    public function send(string $channel, string $recipient, string $message): void;
}
