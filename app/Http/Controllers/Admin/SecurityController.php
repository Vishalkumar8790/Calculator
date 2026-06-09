<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SecurityController extends Controller
{
    public function index()
    {
        return view('security.index');
    }

    public function update()
    {
        return redirect()->route('admin.security')->with('success', 'Security settings updated.');
    }
}
