<?php

namespace App\Http\Controllers;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Rsvp;
use App\Models\Story;
use App\Models\Wish;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $couple = Couple::first();
        $events = Event::all();
        $stories = Story::orderBy('order')->get();
        $galleries = Gallery::orderBy('order')->get();
        $gifts = Gift::all();
        $wishes = Wish::latest()->take(50)->get();
        $guestName = $request->query('to', 'Tamu Undangan');

        return view('invitation', compact(
            'couple',
            'events',
            'stories',
            'galleries',
            'gifts',
            'wishes',
            'guestName'
        ));
    }

    public function storeRsvp(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'attendance' => 'required|in:hadir,tidak',
            'guest_count' => 'required|integer|min:1|max:10',
        ]);

        Rsvp::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas konfirmasi kehadiran Anda!',
        ]);
    }

    public function getWishes()
    {
        $wishes = Wish::latest()->take(50)->get();

        return response()->json($wishes);
    }

    public function storeWish(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $wish = Wish::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ucapan berhasil dikirim!',
            'data' => $wish,
        ]);
    }
}