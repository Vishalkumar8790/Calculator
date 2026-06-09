<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SeoController extends Controller
{
    public function index()
    {
        return view('seo.index');
    }

    public function update()
    {
        return redirect()->route('admin.seo')->with('success', 'SEO settings updated.');
    }
}
