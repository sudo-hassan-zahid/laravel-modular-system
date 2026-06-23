<?php

namespace Modules\Blog\Services;

use Modules\Notifications\Contracts\Notifier;
use Modules\Users\Contracts\UserDirectory;

class PublishesPosts
{
    public function __construct(
        protected UserDirectory $users,
        protected Notifier $notifier,
    ) {
    }

    public function publish(int $authorId, string $title): void
    {
        $email = $this->users->emailForUser($authorId);

        if (! $email) {
            return;
        }

        $this->notifier->send('mail', $email, "Your post [{$title}] is now published.");
    }
}
