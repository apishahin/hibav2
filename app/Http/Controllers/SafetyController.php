<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SafetyController extends Controller
{
    public function index(): View
    {
        return view('pages.safety.index');
    }
}
