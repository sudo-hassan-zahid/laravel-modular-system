<?php

namespace Modules\Notifications\Http\Controllers;

use Illuminate\View\View;

class NotificationsController
{
    public function __invoke(): View
    {
        return view('notifications::index', [
            'title' => 'Notifications Module',
        ]);
    }
}
