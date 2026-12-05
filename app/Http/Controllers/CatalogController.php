<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __invoke(): View
    {
        return view('catalog.index');
    }
}
