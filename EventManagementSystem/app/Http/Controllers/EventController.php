<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use App\Models\EventSeating;
use App\Models\Attendance;

class EventController extends Controller
{

    // Show all events for this organizer
public function index()
{
    $events = Event::where('organizer_id', session('LoggedUser'))->orderBy('date', 'desc')->get();
    return view('Organizers.manageevent', compact('events'));
}
    // Show create event form

    public function create()
    {
        return view('Organizers.addevent');
    }

    // Store new event (status = pending)
    public function store(Request $request)
    {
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

        // Handle banner image upload
        $bannerImagePath = null;
        if ($request->hasFile('banner_image')) {
            $bannerImagePath = $request->file('banner_image')->store('uploads/events', 'public');
        }

        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'date' => $request->date,
            'time' => $request->time,
            'venue' => $request->venue,
            'organizer_id' => session('LoggedUser'),
            'max_participants' => $request->max_participants,
            'banner_image' => $bannerImagePath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Event submitted for admin approval.');
    }

 

// Update event from modal
public function update(Request $request, $id)
{
    $event = Event::where('organizer_id', session('LoggedUser'))->findOrFail($id);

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

    // Handle banner image update and delete old image
    if ($request->hasFile('banner_image')) {
        // Delete old image if exists
        if ($event->banner_image && Storage::disk('public')->exists($event->banner_image)) {
            Storage::disk('public')->delete($event->banner_image);
        }
        // Store new image
        $event->banner_image = $request->file('banner_image')->store('uploads/events', 'public');
    }

    $event->title = $request->title;
    $event->description = $request->description;
    $event->category = $request->category;
    $event->date = $request->date;
    $event->time = $request->time;
    $event->venue = $request->venue;
    $event->max_participants = $request->max_participants;
    $event->save();

    return redirect('/manageevent')->with('success', 'Event updated successfully.');
}
// Delete event
public function destroy($id)
{
    $event = Event::where('organizer_id', session('LoggedUser'))->findOrFail($id);
    $event->delete();
    return redirect('/manageevent')->with('success', 'Event deleted successfully.');
}


// View event details
public function show($id)
{
    $event = Event::where('organizer_id', session('LoggedUser'))->findOrFail($id);
    return view('Website.Pages.events', compact('event'));
}

// HomeController or WebsiteController
public function websiteHome()
{
    $topEvents = Event::where('date', '>=', now())->orderBy('date')->take(3)->get();
    $galleryImages = \App\Models\MediaGallery::where('file_type', 'like', 'image%')->orderBy('created_at', 'desc')->take(8)->get();
    $feedbacks = \App\Models\Feedback::with('event')->orderBy('created_at', 'desc')->take(8)->get();
    return view('Website.index', compact('topEvents', 'galleryImages', 'feedbacks'));
}


public function websiteAllEvents(Request $request)
{
    $category = $request->get('category');
    $Organizer_By = $request->get('organzier_id');
    $from = $request->get('from');
    $to = $request->get('to');
    $search = $request->get('search');
   //  jycvbn
    $type = $request->get('type');
        

    // Dynamic categories for dropdown
    $eventCategories =Event::distinct()->pluck('category');

    $events =Event::query()
        ->when($category, fn($q) => $q->where('category_id', $category))
        // ->when($department, fn($q) => $q->where('department', $department))
        ->when($Organizer_By, fn($q) => $q->where('organizer_id', $Organizer_By))
        ->when($from, fn($q) => $q->whereDate('date', '>=', $from))
        ->when($to, fn($q) => $q->whereDate('date', '<=', $to))
        ->when($search, fn($q) => $q->where('title', 'like', "%$search%"))
        ->when($type, fn($q) => $q->where('category', $type))
        ->orderBy('date', 'asc')
        ->paginate(9);

    $categories = Event::distinct()->pluck('category');
    // $departments = Event::distinct()->pluck('department');
    $departments = \App\Models\Register::distinct()->where('role', 'organizer')->pluck('department');
    $featured = Event::where('status', 'approved')->latest()->first();

    return view('Website.Pages.events', compact('events', 'categories', 'departments', 'featured'));
}


public function registerParticipant(Request $request, $eventId)
{
     if (!session('LoggedUser')) {
        return back()->with('error', 'Please login first to register for an event.');
    }
    
    $studentId = $request->student_id ?? session('LoggedUser');

    // Check if already registered
    $alreadyRegistered = Registration::where('event_id', $eventId)
        ->where('student_id', $studentId)
        ->exists();

    if ($alreadyRegistered) {
        return back()->with('error', 'You have already registered for this event.');
    }

// Jab participant register kare
Attendance::firstOrCreate([
    'event_id' => $eventId,
    'student_id' => session('LoggedUser'),
], [
    'attended' => false,
    'marked_at' => null,
]);

    // Register participant
    Registration::create([
        'event_id' => $eventId,
        'student_id' => $studentId,
        'status'   => 'pending',
        // Add other required fields if any
    ]);

    return back()->with('success', 'Registered successfully!');
}
// public function registerParticipant(Request $request, $id)
// {
//     $request->validate([
//         'studentid' => 'required|integer',
//     ]);

//     Registration::create([
//         'event_id'  => $id,
//         'student_id'=> $request->studentid,
//         'status'   => 'pending',
//     ]);

//     return back()->with('success', 'Registration successful!');
// }

public function participantList()
{
    // Sabhi participants show karne ke liye (ya organizer ke events ke hisab se filter karen)
    $participants = Registration::join('registers', 'eventregistrations.student_id', '=', 'registers.id')
        ->select(
            'eventregistrations.id',
            'eventregistrations.event_id',
            'registers.name as student_name',
            'registers.enrollment_id',
            'registers.department',
            'registers.email',
            'eventregistrations.status',
            'eventregistrations.created_at'
        )
        ->get();

    return view('Organizers.participantlist', compact('participants'));
}


public function updateParticipantStatus(Request $request, $id)
{
    $registration = Registration::findOrFail($id);
    $oldStatus = $registration->status;
    $registration->status = $request->status;
    $registration->save();

    // Event seating update logic
    $eventSeating = EventSeating::where('event_id', $registration->event_id)->first();
    $event = Event::find($registration->event_id);

    // If status is approved and was not approved before
    if ($request->status == 'approved' && $oldStatus != 'approved') {
        if ($eventSeating) {
            // Check if seats_booked < total_seats
            if ($eventSeating->seats_booked < $eventSeating->total_seats) {
                $eventSeating->seats_booked += 1;
            } else {
                // If seats full, add to waitlist_enabled
                $eventSeating->waitlist_enabled += 1;
                $registration->status = 'waitlist';
                $registration->save();
            }
            $eventSeating->save();
        } else {
            // Create new eventseating row
            EventSeating::create([
                'event_id'      => $registration->event_id,
                'total_seats'   => $event ? $event->max_participants : 0,
                'seats_booked'    => 1,
                'waitlist_enabled'    => 0,
            ]);
        }
    }

    // If status is rejected and was previously approved
    if ($request->status == 'rejected' && $oldStatus == 'approved') {
        if ($eventSeating && $eventSeating->seats_booked > 0) {
            $eventSeating->seats_booked -= 1;
            $eventSeating->save();
        }
    }

    // If status is rejected and was previously waitlist
    if ($request->status == 'rejected' && $oldStatus == 'waitlist') {
        if ($eventSeating && $eventSeating->waitlist_enabled > 0) {
            $eventSeating->waitlist_enabled -= 1;
            $eventSeating->save();
        }
    }

    return back()->with('success', 'Participant status updated!');
}

public function deleteParticipant($id)
{
    $registration = Registration::findOrFail($id);
    $registration->delete();
    return back()->with('success', 'Participant deleted!');
}

}