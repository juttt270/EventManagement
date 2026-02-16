<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Event;
use App\Models\Certificate;
use App\Models\Feedback;
use App\Models\Register;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\MediaGallery;
use App\Models\Favourite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ParticipantController extends Controller
{

public function participantDashboard()
{
    $studentId = session('LoggedUser');

    $totalRegistered = Registration::where('student_id', $studentId)->count();
    $approved = Registration::where('student_id', $studentId)->where('status', 'approved')->count();
    $waitlisted = Registration::where('student_id', $studentId)->where('status', 'waitlist')->count();
    $rejected = Registration::where('student_id', $studentId)->where('status', 'rejected')->count();

    $events = Registration::where('student_id', $studentId)
        ->join('events', 'eventregistrations.event_id', '=', 'events.id')
        ->select(
            'events.title',
            'events.date',
            'events.category',
            'events.venue',
            'eventregistrations.status',
            'eventregistrations.created_at'
        )
        ->get();

    return view('Participant.dashboard', compact('totalRegistered', 'approved', 'waitlisted', 'rejected', 'events'));
}

public function cancelRegistration($created_at)
{
    $studentId = session('LoggedUser');
    $registration = Registration::where('student_id', $studentId)->where('created_at', $created_at)->firstOrFail();
    $registration->delete();
    return back()->with('success', 'Registration cancelled!');
}

public function upcomingEvents()
{
    $today = now()->toDateString();
    $events = Event::where('date', '>', $today)
        ->where('status', 'approved')
        ->orderBy('date', 'asc')
        ->get();

    return view('Participant.upcomming', compact('events'));
}


public function myRegisteredEvents()
{
     $studentId = session('LoggedUser');

     $events = Registration::where('student_id', $studentId)
        ->join('events', 'eventregistrations.event_id', '=', 'events.id')
        ->leftJoin('event_seating', 'events.id', '=', 'event_seating.event_id')
        ->select(
            'events.*',
            'event_seating.seats_booked',
            'eventregistrations.status',
            'eventregistrations.created_at'
        )
        ->get();

         return view('Participant.addevent', compact('events'));
}

public function history()
{
    $studentId = session('LoggedUser');
    $today = now()->toDateString();

    $events = Registration::where('student_id', $studentId)
        ->join('events', 'eventregistrations.event_id', '=', 'events.id')
        ->where('events.date', '<', $today)
        ->select(
            'events.*',
            'eventregistrations.status',
            'eventregistrations.created_at'
        )
        ->get();

    return view('Participant.history', compact('events'));
}

public function deleteHistory($created_at)
{
    $studentId = session('LoggedUser');
    $registration = Registration::where('student_id', $studentId)->where('created_at', $created_at)->firstOrFail();
    $registration->delete();
    return back()->with('success', 'History entry deleted!');
}

public function reports()
{
    $studentId = session('LoggedUser');
    $today = now()->toDateString();

    // Status cards
    $registeredEvents = Registration::where('student_id', $studentId)->count();
    $attendedEvents = Registration::where('student_id', $studentId)
        ->join('events', 'eventregistrations.event_id', '=', 'events.id')
        ->where('events.date', '<', $today)
        ->where('eventregistrations.status', 'approved')
        ->count();

    $certificatesEarned = Certificate::where('student_id', $studentId)->count(); // If you have certificates table
    $feedbacksGiven = Feedback::where('student_id', $studentId)->count(); // If you have feedback table

    // Recent activities (latest 5)
    $recentActivities = [];
    $recentRegistrations = Registration::where('student_id', $studentId)
        ->orderBy('created_at', 'desc')->take(2)->get();
    foreach ($recentRegistrations as $reg) {
        $event = Event::find($reg->event_id);
        $recentActivities[] = [
            'type' => 'Registered',
            'event' => $event ? $event->title : 'Event',
            'icon' => '✅',
            'date' => $reg->created_at,
        ];
    }
    $recentAttended = Registration::where('student_id', $studentId)
        ->join('events', 'eventregistrations.event_id', '=', 'events.id')
        ->where('events.date', '<', $today)
        ->where('eventregistrations.status', 'approved')
        ->orderBy('events.date', 'desc')->take(1)->get();
    foreach ($recentAttended as $reg) {
        $recentActivities[] = [
            'type' => 'Attended',
            'event' => $reg->title,
            'icon' => '🎤',
            'date' => $reg->date,
        ];
    }
    $recentCertificates = Certificate::where('student_id', $studentId)
        ->orderBy('created_at', 'desc')->take(1)->get();
    foreach ($recentCertificates as $cert) {
        $event = Event::find($cert->event_id);
        $recentActivities[] = [
            'type' => 'Certificate earned',
            'event' => $event ? $event->title : 'Event',
            'icon' => '📜',
            'date' => $cert->created_at,
        ];
    }
    $recentFeedbacks = Feedback::where('student_id', $studentId)
        ->orderBy('created_at', 'desc')->take(1)->get();
    foreach ($recentFeedbacks as $fb) {
        $event = Event::find($fb->event_id);
        $recentActivities[] = [
            'type' => 'Feedback given',
            'event' => $event ? $event->title : 'Event',
            'icon' => '⭐',
            'date' => $fb->created_at,
        ];
    }

    return view('Participant.reports', compact(
        'registeredEvents',
        'attendedEvents',
        'certificatesEarned',
        'feedbacksGiven',
        'recentActivities'
    ));
}

public function settings()
{
    // Agar aap session('LoggedUser') use kar rahe hain:
    $userId= session('LoggedUser');
    $user = Register::findOrFail($userId); // Assuming 'Register' is your user model

    return view('Participant.settings', compact('user'));
}

public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:registers,email,' . session('LoggedUser'),
        'department' => 'required|string|max:255',
        'enrollment_id' => 'required|string|max:255|unique:registers,enrollment_id,' . session('LoggedUser'),
    ]);
    
      $userId = session('LoggedUser');
    $user = Register::findOrFail($userId); 
    $user->name = $request->name;
    $user->email = $request->email;
    $user->department = $request->department;
    $user->enrollment_id = $request->enrollment_id;
    $user->save();
    return back()->with('success', 'Profile updated successfully!');
}

public function changePassword(Request $request)
{
    $request->validate([
        'current_password'      => 'required',
        'new_password'          => 'required|min:6|confirmed',
        'new_password_confirmation' => 'required|same:new_password',
    ]);

    $userID = session('LoggedUser');
    $user = Register::findOrFail($userID);
    if (!\Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Current password is incorrect']);
    }
    $user->password = bcrypt($request->new_password);
    $user->save();
    return back()->with('success', 'Password changed successfully!');
}

public function announcements()
{
    $announcements = Announcement::with('user')
        ->orderBy('created_at', 'desc')
        ->paginate(10);
    return view('Participant.Announcement', compact('announcements'));
}

public function searchAnnouncements(Request $request)
{
    $query = $request->get('q', '');
    $announcements = Announcement::with('user')
        ->where('title', 'like', "%$query%")
        ->orWhere('content', 'like', "%$query%")
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($a){
            return [
                'id' => $a->id,
                'title' => $a->title,
                'content' => $a->description,
                'posted_by' => $a->user->name ?? 'N/A',
                'role' => ucfirst($a->user->role ?? 'N/A'),
                'date' => \Carbon\Carbon::parse($a->created_at)->format('M d, Y'),
                'action_type' => $a->action_type,
                'action_url' => $a->action_url,
            ];
        });
    return response()->json($announcements);
}

// Feedback methods
public function feedback()
{
    $userId = session('LoggedUser');
    $events = Event::whereHas('registrations', function($q) use ($userId) {
        $q->where('student_id', $userId);
    })->get();

    $feedbacks = Feedback::with(['event', 'student'])
        ->where('student_id', $userId)
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('Participant.feedback', compact('events', 'feedbacks'));
}


public function submitFeedback(Request $request)
{
    $request->validate([
        'eventid' => 'required|exists:events,id',
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'required|string|max:1000',
    ]);

    $studentId = session('LoggedUser'); // ya auth()->id() agar Auth use kar rahe hain

    // Duplicate check
    $already = \App\Models\Feedback::where('event_id', $request->eventid)
        ->where('student_id', $studentId)
        ->first();

    if ($already) {
        return back()->withErrors(['eventid' => 'You have already submitted feedback for this event.']);
    }

    Feedback::create([
        'event_id' => $request->eventid,
        'student_id' => $studentId,
        'rating' => $request->rating,
        'comments' => $request->review,
    ]);

    return back()->with('success', 'Feedback submitted successfully!');
}

public function deleteFeedback($id)
{
    $feedback = Feedback::where('id', $id)->where('student_id', session('LoggedUser'))->firstOrFail();
    $feedback->delete();
    return back()->with('success', 'Review deleted!');
}

//Notifications
public function getNotifications()
{
    $userId = session('LoggedUser');
    $notifications = Notification::where('user_id', $userId)
    ->where('is_read', 0) 
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();
    $unreadCount = Notification::where('user_id', $userId)->where('is_read', 0)->count();
    return response()->json(['notifications' => $notifications, 'unread' => $unreadCount]);
}

public function markNotificationRead(Request $request)
{
    $notificationId = $request->input('id');
    $notification = Notification::where('id', $notificationId)
        ->where('user_id', session('LoggedUser'))
        ->first();
    if ($notification) {
        $notification->is_read = 1;
        $notification->save();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false], 404);
}

// media gallery

    // Show participant's saved media
    public function media(Request $request)
    {
        $userId = session('LoggedUser');
        $category = $request->get('category');
        $search = $request->get('search');

        $favouriteMediaIds = Favourite::where('user_id', $userId)->pluck('media_id');
        $media = MediaGallery::with('event')
            ->whereIn('id', $favouriteMediaIds)
            ->when($category, function($q) use ($category){
                $q->whereHas('event', function($q2) use ($category){
                    $q2->where('category', $category);
                });
            })
            ->when($search, function($q) use ($search){
                $q->where('caption', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
        $categories = Event::distinct()->pluck('category');
        return view('Participant.media', compact('media', 'categories'));
    }

    // Remove from favourite
    public function deleteFavourite($id)
    {
        $userId = session('LoggedUser');
        Favourite::where('user_id', $userId)->where('media_id', $id)->delete();
        return back()->with('success', 'Removed from saved media!');
    }

    // certificate methods

public function certificates()
{
    // Assuming student is logged in and id is available
    $studentId = session('LoggedUser'); // Or Auth::id() if using Auth

    $certificates = Certificate::with('event')
        ->where('student_id', $studentId)
        ->where('fee_paid', '1')
        ->orderBy('issued_at', 'desc')
        ->get();

    return view('Participant.certificate', compact('certificates'));
}

public function downloadCertificate($certificateId)
{
    $certificate = Certificate::findOrFail($certificateId);

    // Security: Ensure only owner can download
    $studentId = session('LoggedUser');
    if ($certificate->student_id != $studentId) {
        abort(403);
    }

    $filePath = storage_path('app/public/' . $certificate->certificate_url);
    return response()->download($filePath, 'Certificate.pdf');
}
}