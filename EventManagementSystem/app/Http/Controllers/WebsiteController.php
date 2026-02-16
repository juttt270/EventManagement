<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MediaGallery;
use App\Models\Event;
use App\Models\Favourite; // Make sure this model exists

class WebsiteController extends Controller
{
    // Show gallery page
    public function gallery(Request $request)
    {
        $category = $request->get('category');
        $search = $request->get('search');
        $media = MediaGallery::with('event')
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
        $favourites = Favourite::where('user_id', session('LoggedUser'))->pluck('media_id')->toArray();
        return view('Website.Pages.gallery', compact('media', 'categories', 'favourites'));
    }

    // Add to favourite
    public function addFavourite($id)
    {
        $userId = session('LoggedUser');
        if (!$userId) {
            return back()->with('error', 'Login required to add favourite.');
        }
        $exists = Favourite::where('user_id', $userId)->where('media_id', $id)->exists();
        if (!$exists) {
            Favourite::create([
                'user_id' => $userId,
                'media_id' => $id,
            ]);
            return back()->with('success', 'Added to favourites!');
        }
        return back()->with('error', 'Already in favourites!');
    }
}