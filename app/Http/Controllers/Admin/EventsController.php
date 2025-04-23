<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CreateEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class EventsController extends Controller{

    public function EventForm(): View
    {
        $organizers = \App\Models\Organizer::all(); //amik data semua dlm organizer table
        return view('admin.event_register', compact('organizers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organizer_id' => 'required',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'activities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_register' => 'required|date',
            'end_register' => 'required|date|after:start_register',
        ]);

        // dd($validated);

         // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('event_images', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['start_datetime'] = Carbon::parse($request->input('start_datetime'));
        $validated['end_datetime'] = Carbon::parse($request->input('end_datetime'));

        $validated['start_register'] = Carbon::parse($request->input('start_register'));
        $validated['end_register'] = Carbon::parse($request->input('end_register'));

        CreateEvent::create($validated);

        return redirect()->route('event.register')->with('success', 'Event registered successfully');
    }

    public function eventlists() : View
    {
        //get all events that has been created
        $events = CreateEvent::latest()->paginate(10);

        //tnjuk semua events dkat view file
        return view('admin.event_lists', compact('events'));
    }

    public function edit(string $id): View
    {
        $event = CreateEvent::findOrFail($id);
        $organizers = \App\Models\Organizer::all();

        return view('admin.event_edit', compact('event', 'organizers'));
    }

    public function update(Request $request, string $id)
    {
        $event = CreateEvent::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organizer_id' => 'required',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'activities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_register' => 'required|date',
            'end_register' => 'required|date|after:start_register',
        ]);

        if($request->hasFile('image')){
            if($event->image){
                Storage::disk('public')->delete($event->image);
            }

            $imagePath = $request->file('image')->store('event_images', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['start_datetime'] = Carbon::parse($request->input('start_datetime'));
        $validated['end_datetime'] = Carbon::parse($request->input('end_datetime'));

        $validated['start_register'] = Carbon::parse($request->input('start_register'));
        $validated['end_register'] = Carbon::parse($request->input('end_register'));

        // Update event fields
        $event->update($validated);

        return redirect()->route('eventlists')->with('success', 'Event updated successfully');
    }

    public function show(string $id): View
    {
        $event = CreateEvent::findOrFail($id);
        return view('admin.event_view', compact('event'));
    }

    public function delete($id): RedirectResponse
    {
        $event = CreateEvent::findOrFail($id);

        if($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('eventlists')->with('success', 'Event deleted successfully.');
    }

}

?>
