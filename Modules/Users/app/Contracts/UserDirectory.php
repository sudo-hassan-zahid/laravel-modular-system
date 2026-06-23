<?php

namespace Modules\Users\Contracts;

interface UserDirectory
{
    public function emailForUser(int $userId): ?string;
}
