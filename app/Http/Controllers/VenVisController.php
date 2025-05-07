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
use App\Mail\VisitorQrMail;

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

        // Generate token
        $token = Str::uuid();

        $visitor = Visitor::create([
            'event_id' => $eventId,
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'agency' => $request->agency,
            'category' => $request->category,
            'token' => $token,
            'is_present' => false, // explicitly set default status
        ]);

        // Create QR code with link
        $qrUrl = route('visitor.checkin', ['token' => $token]);
        $qrCode = QrCode::format('png')->size(300)->generate($qrUrl);

        // Send email
        Mail::to($visitor->email)->send(new VisitorQrMail($visitor, $qrCode));

        return redirect()->route('vendorvisitor', ['id' => $eventId])
            ->with('success', 'Visitor registered successfully. QR code sent to email.');
    }

    public function checkin($token)
    {
        $visitor = Visitor::where('token', $token)->firstOrFail();
        $event = $visitor->event;

        return view('VendorVisitorPage.visitor_checkin', compact('visitor', 'event'));
    }

    public function confirm(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->is_present = true;
        $visitor->save();

        return redirect()->back()->with('success', 'Visitor presence confirmed.');
    }
}
