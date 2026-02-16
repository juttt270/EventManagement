<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Feedback;
use App\Models\Register;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\MediaGallery;
use App\Models\Attendance;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;



class OrganizerController extends Controller
{

    // Organizer Dashboard
    public function dashboard()
    {
        $organizerId = session('LoggedUser');

        // Status Cards
        $upcomingEvents = Event::where('organizer_id', $organizerId)->where('date', '>', now())->count();
        $ongoingEvents = Event::where('organizer_id', $organizerId)->whereDate('date', now())->count();
        $completedEvents = Event::where('organizer_id', $organizerId)->where('date', '<', now())->count();

        // Quick Stats
        $eventIds = Event::where('organizer_id', $organizerId)->pluck('id');
        $totalRegistrations = Registration::whereIn('event_id', $eventIds)->count();
        $avgRating = Feedback::whereIn('event_id', $eventIds)->avg('rating');

        // Registrations Trend (last 6 months)
        $registrationsTrend = Registration::whereIn('event_id', $eventIds)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Participation Stats (per event)
        $participationStats = Event::where('organizer_id', $organizerId)
            ->withCount('registrations')
            ->get();

        return view('Organizers.dashboard', compact(
            'upcomingEvents',
            'ongoingEvents',
            'completedEvents',
            'totalRegistrations',
            'avgRating',
            'registrationsTrend',
            'participationStats'
        ));
    }

    // Organizer Profile
    public function profile()
    {
        $organizer = Register::all()->where('id', session('LoggedUser'))->first();
        return view('Organizers.profile', compact('organizer'));
    }

    public function updateProfile(Request $request)
    {
        $organizer = Register::all()->where('id', session('LoggedUser'))->first();
        $organizer->name        = $request->name;
        $organizer->email       = $request->email;
        $organizer->department  = $request->department;
        $organizer->enrollment_id = $request->enrollment_id;
        $organizer->save();
        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|min:6|confirmed',
            'new_password_confirmation' => 'required|same:new_password',
        ]);
        $organizer = Register::all()->where('id', session('LoggedUser'))->first();
        if (!\Hash::check($request->current_password, $organizer->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        $organizer->password = bcrypt($request->new_password);
        $organizer->save();
        return back()->with('success', 'Password changed successfully!');
    }


    // feedback from participants
    public function feedback()
    {
        $organizerId = session('LoggedUser');
        $events = Event::where('organizer_id', $organizerId)->get();

        $feedbacks = Feedback::with(['event', 'student'])
            ->whereIn('event_id', $events->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalFeedback = $feedbacks->total();
        $pendingReplies = Feedback::whereIn('event_id', $events->pluck('id'))->whereNull('admin_reply')->count();
        $reviewed = Feedback::whereIn('event_id', $events->pluck('id'))->whereNotNull('admin_reply')->count();
        $avgRating = Feedback::whereIn('event_id', $events->pluck('id'))->avg('rating');

        $feedbackTrend = Feedback::whereIn('event_id', $events->pluck('id'))
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('Organizers.feedback', compact(
            'events',
            'feedbacks',
            'totalFeedback',
            'pendingReplies',
            'reviewed',
            'avgRating',
            'feedbackTrend'
        ));
    }

    public function searchFeedback(Request $request)
    {
        $organizerId = session('LoggedUser');
        $events = Event::where('organizer_id', $organizerId)->pluck('id');
        $query = $request->get('q', '');
        $status = $request->get('status', '');
        $eventId = $request->get('event', '');

        $feedbacks = Feedback::with(['event', 'student'])
            ->whereIn('event_id', $events)
            ->when($query, function ($q) use ($query) {
                $q->whereHas('student', function ($qu) use ($query) {
                    $qu->where('name', 'like', "%$query%");
                });
            })
            ->when($status, function ($q) use ($status) {
                if ($status == 'pending') $q->whereNull('admin_reply');
                if ($status == 'reviewed') $q->whereNotNull('admin_reply');
            })
            ->when($eventId, function ($q) use ($eventId) {
                $q->where('event_id', $eventId);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($f) {
                return [
                    'id' => $f->id,
                    'event_title' => $f->event->title ?? 'N/A',
                    'participant_name' => $f->user->name ?? 'N/A',
                    'comment' => $f->review,
                    'rating' => $f->rating,
                    'date' => \Carbon\Carbon::parse($f->created_at)->format('Y-m-d'),
                    'status' => empty($f->organizer_reply) ? 'pending' : 'reviewed',
                    'admin_reply' => $f->organizer_reply,
                ];
            });
        return response()->json($feedbacks);
    }

    public function replyFeedback(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $feedback = Feedback::findOrFail($id);
        $feedback->admin_reply = $request->reply;
        $feedback->save();
        return back()->with('success', 'Reply sent!');
    }

    public function deleteFeedback($id)
    {
        Feedback::findOrFail($id)->delete();
        return back()->with('success', 'Feedback deleted!');
    }

    //announcement route
    public function announce()
    {
        // Agar event_id column nahi hai, to event related filtering hata dein
        // Sirf organizer ki announcements show karein
        $organizerId = session('LoggedUser');
        $announcements = Announcement::where('created_by', $organizerId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Events ki zarurat nahi (agar event_id column nahi hai)
        // $events = Event::where('organizer_id', $organizerId)->get();

        return view('Organizers.anounce', compact('announcements'));
    }

    public function createAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'scheduled_at' => 'nullable|date',
        ]);
        Announcement::create([
            'title' => $request->title,
            'content' => $request->message,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->scheduled_at ? 'scheduled' : 'sent',
            'created_by' => session('LoggedUser'),
        ]);
        // Example: Announcement create hone ke baad
        $participants = Register::where('role', 'participant')->pluck('id');
        $userId = session('LoggedUser');
        foreach ($participants as $userId) {
            Notification::create([
                'user_id' => $userId,
                'type' => 'Announcement', // ya 'Reminder', 'Update'
                'title' => $request->title,
                'message' => $request->message,
                'is_read' => 0,
            ]);
        }
        return back()->with('success', 'Announcement created!');
    }

    public function searchAnnouncements(Request $request)
    {
        $organizerId = session('LoggedUser');
        $query = $request->get('q', '');
        $status = $request->get('status', '');

        $announcements = Announcement::where('created_by', $organizerId)
            ->when($query, function ($q) use ($query) {
                $q->where('title', 'like', "%$query%")
                    ->orWhere('content', 'like', "%$query%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'event_title' => 'N/A', // Event column hata diya
                    'title' => $a->title,
                    'content' => $a->content,
                    'created_by' => $a->creator->name ?? 'Admin',
                    'date_sent' => $a->scheduled_at ? \Carbon\Carbon::parse($a->scheduled_at)->format('Y-m-d H:i') : \Carbon\Carbon::parse($a->created_at)->format('Y-m-d H:i'),
                ];
            });
        return response()->json($announcements);
    }

    public function deleteAnnouncement($id)
    {
        Announcement::findOrFail($id)->delete();
        return back()->with('success', 'Announcement deleted!');
    }


    public function sendAnnouncementNotification($eventId, $title, $message)
    {
        $participants = Registration::where('event_id', $eventId)->pluck('student_id');
        foreach ($participants as $userId) {
            Notification::create([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => 'Notification',
                'is_read' => 0,
            ]);
        }
    }

    // Notification
    // Fetch notifications for organizer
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

    // Mark notification as read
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

    // Show media moderation page
    public function media()
    {
        $media = MediaGallery::with('event')->orderBy('created_at', 'desc')->get();
        $events = Event::orderBy('title')->get();
        $categories = Event::distinct()->pluck('category');
        return view('Organizers.media', compact('media', 'events', 'categories'));
    }

    // Upload media
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,pdf',
            'caption' => 'nullable|string|max:255',
            'event_id' => 'required|exists:events,id',
        ]);
        $file = $request->file('file');
        $filetype = $file->getClientMimeType();
        $path = $file->store('media_gallery', 'public');
        MediaGallery::create([
            'file_type' => $filetype,
            'file_url' => $path,
            'uploaded_by' => session('LoggedUser'),
            'caption' => $request->caption,
            'event_id' => $request->event_id,
        ]);
        return back()->with('success', 'Media uploaded successfully!');
    }

    // Delete media (DB + folder)
    public function deleteMedia($id)
    {
        $media = MediaGallery::findOrFail($id);
        if ($media->file_url) {
            Storage::disk('public')->delete($media->file_url);
        }
        $media->delete();
        return back()->with('success', 'Media deleted successfully!');
    }

    // AJAX filter by category
    public function filterMedia(Request $request)
    {
        $category = $request->get('category');
        $media = MediaGallery::with('event')
            ->when($category, function ($q) use ($category) {
                $q->whereHas('event', function ($q2) use ($category) {
                    $q2->where('category', $category);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();
        $html = view('Admin.partials.media_rows', compact('media'))->render();
        return response()->json(['html' => $html]);
    }

    // attendance methods
    public function attendanceAll(Request $request)
    {
        $search = $request->get('search');

        $attendances = Attendance::with(['student', 'event'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('student', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%")
                        ->orWhere('enrollment_id', 'like', "%$search%");
                })
                    ->orWhereHas('event', function ($q3) use ($search) {
                        $q3->where('title', 'like', "%$search%");
                    });
            })
            ->orderBy('marked_at', 'desc')
            ->paginate(20);

        return view('Organizers.attendance', compact('attendances'));
    }

    public function updateAttendance(Request $request, $attendanceId)
    {
        $attendance = Attendance::findOrFail($attendanceId);

        if ($request->attended == 'yes') {
            $attendance->attended = true;
            $attendance->marked_at = now();
        } else {
            $attendance->attended = false;
            $attendance->marked_at = null;
        }
        $attendance->save();

        return back()->with('success', 'Attendance updated!');
    }


public function certificates(Request $request)
{
    $search = $request->get('search');
    // Attendance approved students only
    $attendances = Attendance::with(['student', 'event', 'certificate'])
        ->where('attended', true)
        ->when($search, function($q) use ($search) {
            $q->whereHas('student', function($q2) use ($search) {
                $q2->where('name', 'like', "%$search%")
                   ->orWhere('enrollment_id', 'like', "%$search%");
            })
            ->orWhereHas('event', function($q3) use ($search) {
                $q3->where('title', 'like', "%$search%");
            });
        })
        ->orderBy('event_id')
        ->paginate(15);

    return view('Organizers.certificate', compact('attendances'));
}

// public function uploadCertificate(Request $request, $attendanceId)
// {
//     $attendance = Attendance::with('student', 'event')->findOrFail($attendanceId);

//     $request->validate([
//         'certificate_file' => 'required|file|mimes:pdf|max:2048',
//     ]);

//     $file = $request->file('certificate_file');
//     $path = $file->store('certificates', 'public');

//     // Certificate entry (feespaid column as status)
//     Certificate::updateOrCreate([
//         'eventid' => $attendance->event_id,
//         'studentid' => $attendance->student_id,
//     ], [
//         'certificateurl' => $path,
//         'feespaid' => 'yes', // status: yes = issued
//         'issuedat' => now(),
//     ]);

//     return back()->with('success', 'Certificate uploaded successfully!');
// }

public function uploadCertificate(Request $request, $attendanceId)
{
    $attendance = Attendance::findOrFail($attendanceId);

    $request->validate([
        'certificate_file' => 'required|file|mimes:pdf|max:2048',
    ]);

    $file = $request->file('certificate_file');
    $path = $file->store('certificates', 'public');

    Certificate::updateOrCreate([
        'event_id' => $attendance->event_id,
        'student_id' => $attendance->student_id,
    ], [
        'certificate_url' => $path,
        'fee_paid' => 1,
        'issued_at' => now(),
    ]);

    return back()->with('success', 'Certificate uploaded successfully!');
}


public function generateCertificate(Request $request)
{
    $request->validate([
        'attendance_id' => 'required|exists:attendance,id',
        'certificate_text' => 'required|string|max:1000',
    ]);

    $attendance = Attendance::with('student', 'event')->findOrFail($request->attendance_id);

    // Placeholders replace
    $text = str_replace(
        ['[Student Name]', '[Event Name]', '[Event Date]'],
        [$attendance->student->name, $attendance->event->title, \Carbon\Carbon::parse($attendance->event->date)->format('d-m-Y')],
        $request->certificate_text
    );

    // PDF generate
    $pdf = Pdf::loadView('Organizers.certificate_pdf', [
        'student' => $attendance->student,
        'event' => $attendance->event,
        'certificate_text' => $text,
    ]);

    $filename = 'certificates/certificate_' . $attendance->student_id . '_' . $attendance->event_id . '_' . time() . '.pdf';
    Storage::disk('public')->put($filename, $pdf->output());

    // DB entry
    Certificate::updateOrCreate([
        'event_id' => $attendance->event_id,
        'student_id' => $attendance->student_id,
    ], [
        'certificate_url' => $filename,
        'fees_paid' => 'yes',
        'issued_at' => now(),
    ]);

    return back()->with('success', 'Certificate generated and uploaded!');
}
}
