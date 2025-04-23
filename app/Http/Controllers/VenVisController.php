<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\CreateEvent;

class VenVisController extends Controller
{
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
