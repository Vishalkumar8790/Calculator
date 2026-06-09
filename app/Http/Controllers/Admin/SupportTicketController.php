<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SupportTicketController extends Controller
{
    public function index()
    {
        return view('support_tickets.index');
    }

    public function show($ticket)
    {
        return view('support_tickets.show', compact('ticket'));
    }

    public function updateStatus($ticket, $status)
    {
        return redirect()->route('admin.support_tickets')->with('success', 'Ticket status updated.');
    }
}
