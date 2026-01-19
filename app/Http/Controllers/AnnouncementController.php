<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;
use App\Mail\AnnouncementMail;

class AnnouncementController extends Controller
{
    public function create()
    {
        return view('announcements.create');
    }

    public function send(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $customers = Customer::whereNotNull('email')->get();

        foreach ($customers as $customer) {
            Mail::to($customer->email)->queue(new AnnouncementMail($request->title, $request->message));
        }

        return redirect('/announcements')->with('success', 'Announcement queued to send to all customers.');
    }
}
