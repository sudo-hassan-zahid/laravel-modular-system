<?php

namespace Modules\Inventory\Http\Controllers;

use Illuminate\View\View;

class InventoryController
{
    public function __invoke(): View
    {
        return view('inventory::index', [
            'title' => 'Inventory Module',
        ]);
    }
}
