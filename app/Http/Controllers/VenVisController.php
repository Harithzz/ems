<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\CreateEvent;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class VenVisController extends Controller
{
    public function index()
    {
        $events = CreateEvent::orderBy('start_datetime', 'asc')->get();

        $currentDateTime = now(); 

        return view('VendorVisitorPage.index', compact('events'), [
            'eventCount' => CreateEvent::count(),
            'finishedEvents' => CreateEvent::where('end_datetime', '<', $currentDateTime)->count(),
            'upcomingEvents' => CreateEvent::where('end_datetime', '>=', $currentDateTime)->count()
        ]);
    }

    public function eventDetails(string $id): View
    {
        $event = CreateEvent::findOrFail($id);
        return view('VendorVisitorPage.event_details', compact('event'));
    }

    public function create($eventId)
    {
        $event = CreateEvent::findOrFail($eventId);
        return view('VendorVisitorPage.visitorform', compact('event'));
    }

    public function store(Request $request, $eventId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string',
            'address' => 'required|string',
            'agency' => 'required|string',

            'category' => 'required|string',
        ]);

        Visitor::create([
            'event_id' => $eventId,
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'agency' => $request->agency,
            'category' => $request->category,
        ]);

        return redirect()->route('vendorvisitor', ['id' => $eventId])->with('success', 'Visitor registered successfully');
    }
}
