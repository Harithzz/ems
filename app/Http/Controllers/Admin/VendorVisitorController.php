<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CreateEvent;
use Illuminate\View\View;
use App\Http\Controllers\Controller;

class VendorVisitorController extends Controller {

    public function index()
    {
        $events = CreateEvent::orderBy('date', 'asc')->get();
        $currentDate = now()->format('Y-m-d');

        return view('VendorVisitorPage.index', compact('events'),
        [
            'eventCount' => CreateEvent::count(),
            'finishedEvents' => CreateEvent::where('date', '<', $currentDate)->count(),
            'upcomingEvents' => CreateEvent::where('date', '>=', $currentDate)->count()
        ]);
    }

    public function eventDetails(string $id): View
    {
        $event = CreateEvent::findOrFail($id);
        return view('VendorVisitorPage.event_details', compact('event'));
    }
}
?>
