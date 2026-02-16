<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Register;
use Illuminate\Http\Request;
use App\Mail\AnnouncementMail;
use Illuminate\Support\Facades\Mail;
use App\models\Notification;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::all();
        return view('Admin.announcements', ['announcement' => $announcements]);
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'target_audience' => 'required|string',
        'message' => 'required|string',
    ]);

    // Save announcement in DB
    $announcement = Announcement::create([
        'title' => $validated['title'],
        'content' => $validated['message'],
        'target_audience' => trim($validated['target_audience']),
        'created_by' => session('LoggedUser'),
    ]);

    // Notifications for participants (or as needed)
    if ($announcement->target_audience === 'all') {
        $users = Register::pluck('id');
    } else {
        $users = Register::where('role', $announcement->target_audience)->pluck('id');
    }
    foreach ($users as $uid) {
        Notification::create([
            'user_id' => $uid,
            'type' => 'Announcement',
            'title' => $validated['title'],
            'message' => $validated['message'],
            'is_read' => 0,
        ]);
    }

    // Email sending with error handling
    try {
        if ($announcement->target_audience === 'all') {
            $emails = Register::pluck('email');
        } else {
            $emails = Register::where('role', $announcement->target_audience)->pluck('email');
        }
        foreach ($emails as $email) {
            Mail::to($email)->send(new AnnouncementMail($announcement));
        }
        return redirect()->back()->with('success', 'Announcement created, notifications sent & emails delivered!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Announcement created & notifications sent, but emails could not be delivered. Please check your network connection.');
    }
}

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->back()->with('success', 'Announcement deleted successfully!');
    }
}
