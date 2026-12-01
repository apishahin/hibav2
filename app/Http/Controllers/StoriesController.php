<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use Illuminate\Contracts\View\View;

class StoriesController extends Controller
{
    public function index(): View
    {
        return view('pages.stories.index', [
            'stories' => GratitudeNote::with(['author', 'recipient'])->public()->latest()->paginate(9),
        ]);
    }
}
