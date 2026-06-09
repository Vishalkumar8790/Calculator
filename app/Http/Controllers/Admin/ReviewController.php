<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function index()
    {
        return view('reviews.index');
    }

    public function approve($review)
    {
        return redirect()->route('admin.reviews')->with('success', 'Review approved.');
    }

    public function reject($review)
    {
        return redirect()->route('admin.reviews')->with('success', 'Review rejected.');
    }
}
