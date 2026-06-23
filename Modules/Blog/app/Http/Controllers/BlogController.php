<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\View\View;

class BlogController
{
    public function __invoke(): View
    {
        return view('blog::index', [
            'title' => 'Blog Module',
        ]);
    }
}
