<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TranslationController extends Controller
{
    public function index()
    {
        return view('translations.index');
    }

    public function edit($locale)
    {
        return view('translations.edit', compact('locale'));
    }
}
