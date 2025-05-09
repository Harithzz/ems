<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\CreateEvent;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use App\Mail\VisitorQrCodeMail;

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
        // Validate user input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'agency' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        // Generate a unique token
        $validated['event_id'] = $eventId;
        $validated['is_present'] = false;

        // Store visitor in the database
        Visitor::create($validated);

        return redirect()->route('vendorvisitor', ['id' => $eventId])
            ->with('success', 'Visitor registered successfully.');
    }

    public function confirm(Visitor $visitor)
    {
        return view('VendorVisitorPage.confirm', compact('visitor'));
    }

    public function markPresent(Request $request, Visitor $visitor)
    {
        $visitor->update(['is_present' => true]);

        return redirect()->route('vendorvisitor', $visitor->id)->with('success', 'Kehadiran telah disahkan.');
    }
}
