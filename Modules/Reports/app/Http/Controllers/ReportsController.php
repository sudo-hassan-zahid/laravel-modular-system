<?php

namespace Modules\Reports\Http\Controllers;

use Illuminate\View\View;

class ReportsController
{
    public function __invoke(): View
    {
        return view('reports::index', [
            'title' => 'Reports Module',
        ]);
    }
}
