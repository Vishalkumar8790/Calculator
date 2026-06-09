<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiKeyController extends Controller
{
    public function index()
    {
        return view('api_keys.index');
    }

    public function create()
    {
        return view('api_keys.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.api_keys')->with('success', 'API key created.');
    }
}
