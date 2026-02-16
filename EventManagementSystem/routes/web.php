<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\ContactController;

// Home page (replace old home route)
Route::get('/', [EventController::class, 'websiteHome'])->name('website.home');

// All events page
Route::get('/events', [EventController::class, 'websiteAllEvents'])->name('website.events');

//Registers Route
Route::get('/register', [RegisterController::class, 'Register'])->name('website.register');
Route::post('/registerUser', [RegisterController::class, 'RegisterUser'])->name('website.register.store');

// Login Route
Route::get('/login', [RegisterController::class, 'Login'])->name('website.login');
Route::post('/loginUser', [RegisterController::class, 'LoginUser'])->name('website.login.store');

// Static Website Pages (no controller)
Route::view('/about', 'Website.Pages.about')->name('website.about');
Route::view('/contact', 'Website.Pages.contact')->name('website.contact');
Route::post('/contactstore', [ContactController::class, 'store'])->name('contact.store');
Route::get('/gallery', [WebsiteController::class, 'gallery'])->name('website.gallery');
Route::post('/gallery/favourite/{id}', [WebsiteController::class, 'addFavourite'])->name('gallery.favourite');
Route::view('/sitemap', 'Website.Pages.sitemap')->name('website.sitemap');

// Logout Route
Route::get('/logout', [RegisterController::class, 'Logout'])->name('website.logout');


//organizer panel  ///////////////////////////////////////////////////////////////
Route::get('/organizer', [OrganizerController::class, 'dashboard'])->name('organizer.dashboard');
// Event Management Routes
Route::get('/addevent', [EventController::class, 'create']);
Route::post('/addevent', [EventController::class, 'store']);
Route::get('/manageevent', [EventController::class, 'index']);
// Add edit/update/delete as needed
Route::get('/event/edit/{id}', [EventController::class, 'edit']);
Route::put('/event/update/{id}', [EventController::class, 'update']);
Route::delete('/event/delete/{id}', [EventController::class, 'destroy']);
//organizer profile
Route::get('/oprofile', [OrganizerController::class, 'profile'])->name('organizer.profile');
Route::post('/organizer/update-profile', [OrganizerController::class, 'updateProfile'])->name('organizer.updateProfile');
Route::post('/organizer/change-password', [OrganizerController::class, 'changePassword'])->name('organizer.changePassword');
Route::get('/participant', [EventController::class, 'participantList'])->name('organizer.participants');
//feedback routes
Route::get('/ofeedback', [OrganizerController::class, 'feedback'])->name('organizer.feedback');
Route::get('/organizer/feedback/search', [OrganizerController::class, 'searchFeedback'])->name('organizer.feedback.search');
Route::post('/organizer/feedback/reply/{id}', [OrganizerController::class, 'replyFeedback'])->name('organizer.feedback.reply');
Route::delete('/organizer/feedback/delete/{id}', [OrganizerController::class, 'deleteFeedback'])->name('organizer.feedback.delete');
//announcement route
Route::get('/anounce', [OrganizerController::class, 'announce'])->name('organizer.announce');
Route::post('/organizer/announcement/create', [OrganizerController::class, 'createAnnouncement'])->name('organizer.announcement.create');
Route::get('/organizer/announcement/search', [OrganizerController::class, 'searchAnnouncements'])->name('organizer.announcement.search');
Route::delete('/organizer/announcement/delete/{id}', [OrganizerController::class, 'deleteAnnouncement'])->name('organizer.announcement.delete');

// Route::view('attendance','Organizers.attendance');
Route::get('/attendance', [OrganizerController::class, 'attendanceAll'])->name('organizer.attendance.all');
Route::post('/attendance/update/{attendanceId}', [OrganizerController::class, 'updateAttendance'])->name('organizer.attendance.update');
// Organizer certificate management
Route::get('certificateissue', [OrganizerController::class, 'certificates'])->name('organizer.certificates');
Route::post('/organizer/certificate/upload/{attendanceId}', [OrganizerController::class, 'uploadCertificate'])->name('organizer.certificate.upload');
// Route::post('/organizer/certificate/upload', [OrganizerController::class, 'uploadCertificate'])->name('organizer.certificate.upload');
Route::post('/organizer/certificate/generate', [OrganizerController::class, 'generateCertificate'])->name('organizer.certificate.generate');
// Route::view('certificateissue','Organizers.certificate');

Route::get('/omedia', [OrganizerController::class, 'media'])->name('organizer.media');
Route::post('/organizer/media/upload', [OrganizerController::class, 'uploadMedia'])->name('organizer.media.upload');
Route::delete('/organizer/media/delete/{id}', [OrganizerController::class, 'deleteMedia'])->name('organizer.media.delete'); 
Route::get('/organizer/media/filter', [OrganizerController::class, 'filterMedia'])->name('organizer.media.filter');


// Admin Panel /////////////////////////////////////////////////////////////////
Route::get('/adminpanel', [AdminEventController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/Aparticipants', [AdminEventController::class, 'participants'])->name('admin.participants');
Route::post('/admin/participants/add', [AdminEventController::class, 'addParticipant'])->name('admin.participants.add');
Route::delete('/admin/participants/delete/{id}', [AdminEventController::class, 'deleteParticipant'])->name('admin.participants.delete');
Route::get('/admin/participants/search', [AdminEventController::class, 'searchParticipants'])->name('admin.participants.search');
//organizer routes
Route::get('/organizers', [AdminEventController::class, 'organizers'])->name('admin.organizers');
Route::post('/admin/organizers/add', [AdminEventController::class, 'addOrganizer'])->name('admin.organizers.add');
Route::delete('/admin/organizers/delete/{id}', [AdminEventController::class, 'deleteOrganizer'])->name('admin.organizers.delete');
Route::get('/admin/organizers/search', [AdminEventController::class, 'searchOrganizers'])->name('admin.organizers.search');
//report - analytics route
Route::get('/reports-analytics', [AdminEventController::class, 'reportsAnalytics'])->name('admin.reports.analytics');
//profile route
Route::get('/profile', [AdminEventController::class, 'setting'])->name('admin.setting');
Route::post('/admin/update-profile', [AdminEventController::class, 'updateProfile'])->name('admin.updateProfile');
Route::post('/admin/change-password', [AdminEventController::class, 'changePassword'])->name('admin.changePassword');
// Admin Event Management Routes
Route::get('pending-events', [AdminEventController::class, 'pendingEvents'])->name('admin.pending');
Route::post('/admin/event/approve/{id}', [AdminEventController::class, 'approve']);
Route::post('/admin/event/reject/{id}', [AdminEventController::class, 'reject']);
Route::get('/approved-events', [AdminEventController::class, 'approvedEvents'])->name('admin.approved');
Route::get('/rejected-events', [AdminEventController::class, 'rejectedEvents'])->name('admin.rejected');
Route::post('/admin/event/update-status/{id}', [AdminEventController::class, 'updateStatus']);
Route::get('/admin/event/edit/{id}', [AdminEventController::class, 'edit']);
Route::post('/admin/event/update/{id}', [AdminEventController::class, 'update']);
Route::delete('/admin/event/delete/{id}', [AdminEventController::class, 'destroy']);
Route::post('/admin/event/reschedule/{id}', [AdminEventController::class, 'updateSchedule']);
// Announcement Routes
Route::post('/admin/announcement', [AnnouncementController::class, 'store'])->name('admin.announcement.store');
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('admin.announcements');
Route::delete('/admin/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('admin.announcements.destroy');
//feedback routes
Route::get('/feedback-reviews', [AdminEventController::class, 'feedbackReviews'])->name('admin.feedback.reviews');
Route::get('/admin/feedback/search', [AdminEventController::class, 'searchFeedback'])->name('admin.feedback.search');
Route::delete('/admin/feedback/delete/{id}', [AdminEventController::class, 'deleteFeedback'])->name('admin.feedback.delete');
Route::post('/admin/feedback/reply/{id}', [AdminEventController::class, 'replyFeedback'])->name('admin.feedback.reply');
//media moderation
Route::get('/media-moderation', [AdminEventController::class, 'mediaModeration'])->name('admin.media.moderation');
Route::post('/admin/media/upload', [AdminEventController::class, 'uploadMedia'])->name('admin.media.upload');
Route::delete('/admin/media/delete/{id}', [AdminEventController::class, 'deleteMedia'])->name('admin.media.delete');
Route::get('/admin/media/filter', [AdminEventController::class, 'filterMedia'])->name('admin.media.filter');

// Participant Route //////////////////////////////////////////////////////////
Route::get('/participantpanel', [ParticipantController::class, 'participantDashboard'])->name('participant.dashboard');
Route::delete('/participant/cancel-registration/{created_at}', [ParticipantController::class, 'cancelRegistration']);

// Participant History Route
Route::get('/history', [ParticipantController::class, 'history'])->name('participant.history');
Route::delete('/participant/delete-history/{created_at}', [ParticipantController::class, 'deleteHistory']);
Route::get('/reports', [ParticipantController::class, 'reports'])->name('participant.reports');

//profile routes
Route::get('/settings', [ParticipantController::class, 'settings'])->name('participant.settings');
Route::post('/participant/update-profile', [ParticipantController::class, 'updateProfile'])->name('participant.updateProfile');
Route::post('/participant/change-password', [ParticipantController::class, 'changePassword'])->name('participant.changePassword');
Route::get('/add-event', [ParticipantController::class, 'myRegisteredEvents'])->name('participant.addevent');
Route::get('/upcoming', [ParticipantController::class, 'upcomingEvents'])->name('participant.upcoming');
// announcements=
Route::get('/announcement', [ParticipantController::class, 'announcements'])->name('participant.announcements');
Route::get('/participant/announcement/search', [ParticipantController::class, 'searchAnnouncements'])->name('participant.announcement.search');
//feedback routes
Route::get('/feedback', [ParticipantController::class, 'feedback'])->name('participant.feedback');
Route::post('/participant/feedback/submit', [ParticipantController::class, 'submitFeedback'])->name('participant.feedback.submit');
Route::delete('/participant/feedback/delete/{id}', [ParticipantController::class, 'deleteFeedback'])->name('participant.feedback.delete');

// Route::get('/participants', function () {
//     return view('Participant.myregistered');
// })->name('participant.myregistered');

// Participant certificate list
Route::get('/certificate', [ParticipantController::class, 'certificates'])->name('participant.certificates');

// Certificate download
Route::get('/participant/certificate/download/{certificateId}', [ParticipantController::class, 'downloadCertificate'])->name('participant.certificate.download');

// Route::get('/certificate', function () {
//     return view('Participant.certificate');
// })->name('participant.certificate');

Route::get('/media', [ParticipantController::class, 'media'])->name('participant.media');
Route::post('/participant/media/delete/{id}', [ParticipantController::class, 'deleteFavourite'])->name('participant.media.delete');



// Event Registration Route
Route::post('/event/register/{id}', [EventController::class, 'registerParticipant']);
Route::get('/organizer/participants/{eventId}', [EventController::class, 'participantList'])->name('organizer.participants');
Route::post('/organizer/participant/update-status/{id}', [EventController::class, 'updateParticipantStatus']);
Route::delete('/organizer/participant/delete/{id}', [EventController::class, 'deleteParticipant']);

// Notification Route participant
Route::get('/participant/notifications', [ParticipantController::class, 'getNotifications'])->name('participant.notifications');
Route::post('/participant/notification/read', [ParticipantController::class, 'markNotificationRead'])->name('participant.notification.read');

// Notification Route organizer
Route::get('/organizer/notifications', [OrganizerController::class, 'getNotifications'])->name('organizer.notifications');
Route::post('/organizer/notification/read', [OrganizerController::class, 'markNotificationRead'])->name('organizer.notification.read');

// Notification Route admin
Route::get('/admin/notifications', [AdminController::class, 'getNotifications'])->name('admin.notifications');
Route::post('/admin/notification/read', [AdminController::class, 'markNotificationRead'])->name('admin.notification.read');
