<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Register;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\MediaGallery;
use Illuminate\Support\Facades\Storage;


class AdminEventController extends Controller
{

    // Dashboard
    public function dashboard()
    {
        // Status cards
        $totalUsers = Register::count();
        $totalEvents = Event::count();
        $pendingApprovals = Event::where('status', 'pending')->count();
        $feedbackReceived = Feedback::count();

        // User growth (last 6 months)
        $userGrowth = Register::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Event categories (pie chart)
        $eventCategories = Event::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        // Recent activity (latest 10)
        $recentActivity = Registration::with(['student', 'event'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('Admin.dashboard', compact(
            'totalUsers',
            'totalEvents',
            'pendingApprovals',
            'feedbackReceived',
            'userGrowth',
            'eventCategories',
            'recentActivity'
        ));
    }
    //event functions
    // Show all pending events
    public function pendingEvents()
    {
        $events = Event::where('status', 'pending')->orderBy('date', 'desc')->get();
        return view('Admin.pending-event', compact('events'));
    }

    // Approve event
    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'approved';
        $event->save();
        return redirect()->back()->with('success', 'Event approved successfully.');
    }

    // Reject event
    public function reject($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'rejected';
        $event->save();
        return redirect()->back()->with('success', 'Event rejected.');
    }

    // Show all approved events
    public function approvedEvents()
    {
        $events = Event::where('status', 'approved')->orderBy('date', 'desc')->get();
        return view('Admin.approved-event', compact('events'));
    }

    // Show all rejected events
    public function rejectedEvents()
    {
        $events = Event::where('status', 'rejected')->orderBy('date', 'desc')->get();
        return view('Admin.rejected-event', compact('events'));
    }

    public function updateStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $event->status = $request->status;
        $event->save();
        return redirect()->back()->with('success', 'Event status updated!');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->back()->with('success', 'Event deleted!');
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'category' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'venue' => 'required|string|max:100',
            'max_participants' => 'required|integer|min:1',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle banner image update and delete old image if new uploaded
        if ($request->hasFile('banner_image')) {
            if ($event->banner_image && Storage::disk('public')->exists($event->banner_image)) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $event->banner_image = $request->file('banner_image')->store('uploads/events', 'public');
        }
        // If no new image, keep previous image (do nothing)

        $event->title = $request->title;
        $event->description = $request->description;
        $event->category = $request->category;
        $event->date = $request->date;
        $event->time = $request->time;
        $event->venue = $request->venue;
        $event->max_participants = $request->max_participants;
        $event->save();

        return redirect('/pending-events')->with('success', 'Event updated!');
    }

    public function updateSchedule(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
        ]);
        $event->date = $request->date;
        $event->time = $request->time;
        $event->save();
        return redirect('/approved-events')->with('success', 'Event rescheduled!');
    }

    //participant functions
    public function participants()
    {
        // 10 participants per page
        $participants = Register::where('role', 'participant')->paginate(10);
        return view('Admin.participants', compact('participants'));
    }

    public function addParticipant(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:registers,email',
            'password' => 'required|min:6',
            'enrollment_id' => 'required',
            'department' => 'required',
        ]);
        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'enrollment_id' => $request->enrollment_id,
            'department' => $request->department,
            'role' => 'participant',
        ]);
        return back()->with('success', 'Participant added!');
    }

    public function deleteParticipant($id)
    {
        Register::where('id', $id)->where('role', 'participant')->delete();
        return back()->with('success', 'Participant deleted!');
    }

    public function searchParticipants(Request $request)
    {
        $query = $request->get('q', '');
        $participants = Register::where('role', 'participant')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                    ->orWhere('email', 'like', "%$query%")
                    ->orWhere('enrollment_id', 'like', "%$query%")
                    ->orWhere('department', 'like', "%$query%");
            })
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'email' => $p->email,
                    'profile_image' => $p->profile_image,
                    'member_since' => \Carbon\Carbon::parse($p->created_at)->format('M Y'),
                    'events_joined' => $p->registrations()->count(),
                    'enrollment_id' => $p->enrollment_id,
                    'department' => $p->department,
                ];
            });
        return response()->json($participants);
    }

    //organizer functions
    public function organizers()
    {
        // 10 organizers per page
        $organizers = Register::where('role', 'organizer')->paginate(10);
        return view('Admin.organizers', compact('organizers'));
    }

    public function addOrganizer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:registers,email',
            'password' => 'required|min:6',
            'department' => 'required',
            'enrollment_id' => 'required|unique:registers,enrollment_id',
        ]);
        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'department' => $request->department,
            'enrollment_id' => $request->enrollment_id,
            'role' => 'organizer',
        ]);
        return back()->with('success', 'Organizer added!');
    }

    public function deleteOrganizer($id)
    {
        Register::where('id', $id)->where('role', 'organizer')->delete();
        return back()->with('success', 'Organizer deleted!');
    }

    public function searchOrganizers(Request $request)
    {
        $query = $request->get('q', '');
        $organizers = Register::where('role', 'organizer')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                    ->orWhere('email', 'like', "%$query%")
                    ->orWhere('department', 'like', "%$query%");
            })
            ->get()
            ->map(function ($o) {
                return [
                    'id' => $o->id,
                    'name' => $o->name,
                    'email' => $o->email,
                    'profile_image' => $o->profile_image,
                    'member_since' => \Carbon\Carbon::parse($o->created_at)->format('M Y'),
                    'department' => $o->department,
                ];
            });
        return response()->json($organizers);
    }

    //reports and analytics functions
    public function reportsAnalytics()
    {
        // Event Performance (top 5 events by participants)
        $eventPerformance = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(5)
            ->get();

        // User Engagement (monthly registrations)
        $userEngagement = Registration::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top Performing Events Table
        $topEvents = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(10)
            ->get();

        // Key Metrics
        $totalRevenue = $topEvents->sum('revenue'); // If revenue column exists
        $avgRating = Feedback::avg('rating');
        $completionRate = Registration::where('status', 'approved')->count() / max(Registration::count(), 1) * 100;
        $totalEvents = Event::count();
        $totalParticipants = Registration::distinct('student_id')->count('student_id');

        return view('Admin.reports-analytics', compact(
            'eventPerformance',
            'userEngagement',
            'topEvents',
            'totalRevenue',
            'avgRating',
            'completionRate',
            'totalEvents',
            'totalParticipants'
        ));
    }

    //profile functions
    public function setting()
    {
        $admin = session('LoggedUser') ? Register::find(session('LoggedUser')) : null;
        return view('Admin.setting', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:registers,email,' . session('LoggedUser'),
            'department' => 'required|string|max:100',
            'enrollment_id' => 'required|string|max:50|unique:registers,enrollment_id,' . session('LoggedUser'),
        ]);
        $admin = Register::all()->find(session('LoggedUser'));
        $admin->name = $request->name;
        $admin->email      = $request->email;
        $admin->enrollment_id = $request->enrollment_id;
        $admin->department = $request->department;
        $admin->save();
        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|min:6|confirmed',
            'new_password_confirmation' => 'required|same:new_password',
        ]);
        $admin = Register::all()->find(session('LoggedUser'));
        if (!\Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        $admin->password = bcrypt($request->new_password);
        $admin->save();
        return back()->with('success', 'Password changed successfully!');
    }

    //feedback functions
    public function feedbackReviews()
    {
        $feedbacks = Feedback::with(['student', 'event'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('Admin.feedbacks-reviews', compact('feedbacks'));
    }

    public function searchFeedback(Request $request)
    {
        $query = $request->get('q', '');
        $feedbacks = Feedback::with(['student', 'event'])
            ->whereHas('student', function ($q) use ($query) {
                $q->where('name', 'like', "%$query%");
            })
            ->orWhereHas('event', function ($q) use ($query) {
                $q->where('title', 'like', "%$query%");
            })
            ->orWhere('review', 'like', "%$query%")
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($f) {
                return [
                    'id' => $f->id,
                    'user_name' => $f->student->name ?? 'N/A',
                    'profile_image' => $f->student->profile_image ?? 'https://ui-avatars.com/api/?name=' . urlencode($f->student->name),
                    'event_title' => $f->event->title ?? 'N/A',
                    'rating' => $f->rating,
                    'comments' => $f->review,
                    'date' => \Carbon\Carbon::parse($f->created_at)->format('M d, Y'),
                ];
            });
        return response()->json($feedbacks);
    }

    public function deleteFeedback($id)
    {
        Feedback::findOrFail($id)->delete();
        return back()->with('success', 'Feedback deleted!');
    }

    public function replyFeedback(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $feedback = Feedback::findOrFail($id);
        $feedback->admin_reply = $request->reply;
        $feedback->save();
        return back()->with('success', 'Reply sent!');
    }

    public function getNotifications()
    {
        $userId = session('LoggedUser');
        $notifications = \App\Models\Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        $unreadCount = \App\Models\Notification::where('user_id', $userId)->where('is_read', 0)->count();
        return response()->json(['notifications' => $notifications, 'unread' => $unreadCount]);
    }

    public function markNotificationRead(Request $request)
    {
        $notificationId = $request->input('id');
        $notification = \App\Models\Notification::where('id', $notificationId)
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
    public function mediaModeration()
    {
        $media = MediaGallery::with('event')->orderBy('created_at', 'desc')->get();
        $events = Event::orderBy('title')->get();
        $categories = Event::distinct()->pluck('category');
        return view('Admin.media-moderation', compact('media', 'events', 'categories'));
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
        Storage::disk('public')->delete($media->file_url);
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
}
