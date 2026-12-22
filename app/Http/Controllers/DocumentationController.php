<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(): View
    {
        $path = storage_path('app/documentations.json');
        $items = File::exists($path) ? json_decode(File::get($path), true) : [];

        $documentations = collect(is_array($items) ? $items : [])
            ->where('status', 'tersedia')
            ->sortBy('code')
            ->values();

        return view('documentation.index', compact('documentations'));
    }
}
