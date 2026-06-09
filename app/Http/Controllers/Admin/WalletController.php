<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class WalletController extends Controller
{
    public function index()
    {
        return view('wallets.index');
    }

    public function transaction($wallet)
    {
        return view('wallets.transaction', compact('wallet'));
    }
}
