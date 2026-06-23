<?php

namespace Modules\Users\Http\Controllers;

use Illuminate\View\View;

class UsersController
{
    public function __invoke(): View
    {
        return view('users::index', [
            'title' => 'Users Module',
        ]);
    }
}
