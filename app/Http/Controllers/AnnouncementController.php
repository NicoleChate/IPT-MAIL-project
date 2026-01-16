<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Customer; 
use App\Mail\AnnouncementMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AnnouncementController extends Controller
{
    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
        ]);

    
        Announcement::create([
            'title'     => $data['title'],
            'message'   => $data['message'],
            'date_sent' => now(),
        ]);

        //  magkuha ug customer emails
        $emails = Customer::pluck('email')->toArray();

        //  Mo Filter out ug mga invalid emails
        $emails = array_filter($emails, fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL));

        // mosend ra ug nay valid recipients

        if (!empty($emails)) {
            try {
                Mail::to($emails)->send(new AnnouncementMail($data));
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Mail send error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Announcement sent and saved successfully!');
    }
}
