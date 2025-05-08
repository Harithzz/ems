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
        $validated['token'] = Str::uuid();
        $validated['event_id'] = $eventId;
        $validated['is_present'] = false;

        // Store visitor in the database
        $visitor = Visitor::create($validated);

        // Generate QR Code URL and image (in base64 PNG)
        $qrUrl = route('visitor.checkin', ['token' => $visitor->token]);
        $qrCodeSvg = QrCode::format('svg')->size(300)->generate($qrUrl);
        $qrCodeBase64 = base64_encode($qrCodeSvg);

        // Send email with embedded QR
        Mail::to($visitor->email)->send(new VisitorQrCodeMail($visitor, $qrCodeBase64));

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
