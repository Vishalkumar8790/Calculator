<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('subscriptions.index');
    }

    public function show($subscription)
    {
        return view('subscriptions.show', compact('subscription'));
    }

    public function cancel($subscription)
    {
        return redirect()->route('admin.subscriptions')->with('success', 'Subscription cancelled.');
    }
}
