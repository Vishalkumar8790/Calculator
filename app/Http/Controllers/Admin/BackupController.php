<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BackupController extends Controller
{
    public function index()
    {
        return view('backup.index');
    }

    public function download($filename)
    {
        return response()->download(storage_path('app/backups/' . $filename));
    }
}
