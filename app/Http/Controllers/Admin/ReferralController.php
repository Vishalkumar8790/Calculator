<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReferralController extends Controller
{
    public function index()
    {
        return view('referrals.index');
    }

    public function details($referral)
    {
        return view('referrals.show', compact('referral'));
    }
}
