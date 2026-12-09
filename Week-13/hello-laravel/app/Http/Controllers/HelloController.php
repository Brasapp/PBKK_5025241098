<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    /** GET /hello → "Hello, World!" */
    public function index(): View
    {
        return view('hello', ['name' => 'World']);
    }

    /** GET /hello/{name} → sapaan dengan nama dari URL (di-escape otomatis oleh Blade). */
    public function greet(string $name): View
    {
        return view('hello', ['name' => $name]);
    }
}
