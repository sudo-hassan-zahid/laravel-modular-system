<?php

namespace Modules\Users\Services;

use Modules\Users\Contracts\UserDirectory;

class InMemoryUserDirectory implements UserDirectory
{
    public function emailForUser(int $userId): ?string
    {
        return [
            1 => 'owner@example.test',
            2 => 'editor@example.test',
        ][$userId] ?? null;
    }
}
