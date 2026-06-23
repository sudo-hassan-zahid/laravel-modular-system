<?php

namespace Modules\Orders\Http\Controllers;

use Illuminate\View\View;

class OrdersController
{
    public function __invoke(): View
    {
        return view('orders::index', [
            'title' => 'Orders Module',
        ]);
    }
}
