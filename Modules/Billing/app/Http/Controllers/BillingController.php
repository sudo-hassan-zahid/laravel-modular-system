<?php

namespace Modules\Billing\Http\Controllers;

use Illuminate\View\View;

class BillingController
{
    public function __invoke(): View
    {
        return view('billing::index', [
            'title' => 'Billing Module',
        ]);
    }
}
