<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Organizer;
use Carbon\Carbon;
use App\Models\CreateEvent;
use App\Models\Visitor;

class OrganizerPageController extends Controller
{
    public function LoginForm()
    {
        return view('organizerpage.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $organizer = Organizer::where('username', $request->username)->first();

        if($organizer && Hash::check($request->password, $organizer->password)){
            session(['organizer_logged_in' => true, 'organizer_id' => $organizer->id]);
            return redirect()->route('organizer.dashboard', ['id' => $organizer->id]);
        }

        return back()->withErrors([
            'login_error' => 'Invalid Credentials.',
        ]);
    }

    public function dashboard($id)
    {
        $now = Carbon::now();

        if(!session('organizer_logged_in') || !session('organizer_id'))
        {
            return redirect()->route('organizer.login');
        }

        $organizer = Organizer::with(['event.visitors'])->find(session('organizer_id'));

        if(!$organizer){
            return redirect()->route('organizer.login')->withErrors(['login_error' => 'Invalid session data']);
        }

        $today = Carbon::today();

        //Get total events
        $totalEvents = $organizer->event()->count();

        //Get upcoming events
        $upcomingEvents = $organizer->event()->where('start_datetime', '>', $now)->count();

        //Get finished events
        $finishedEvents = $organizer->event()->where('end_datetime', '<', $now)->count();

        //Get total visitors for specific organzer
        $eventIds = $organizer->event()->pluck('id');
        $totalVisitors = Visitor::whereIn('event_id', $eventIds)->count();

        $organizerpic = Organizer::findOrFail($id);

        return view('organizerpage.dashboard', compact(
            'organizer',
            'totalEvents',
            'upcomingEvents',
            'finishedEvents',
            'totalVisitors',
            'organizerpic'
        ));
    }

    public function events()
    {
        if(!session('organizer_logged_in') || !session('organizer_id'))
        {
            return redirect()->route('organizer.login');
        }

        $organizerId = session('organizer_id');

        //amik events based on specific organizer to
        $events = CreateEvent::where('organizer_id', $organizerId)->withCount('visitors')->get();

        return view('organizerpage.events', compact('events'));
    }

    public function logout()
    {
        session()->forget(['organizer_logged_in', 'organizer_id']);
        return redirect()->route('organizer.login');
    }
}

?>
