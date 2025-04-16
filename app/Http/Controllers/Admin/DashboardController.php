<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CreateEvent;
use App\Models\Organizer;
use App\Http\Controllers\Controller;

class DashboardController extends Controller{

    public function dashboard()
    {
        $currentDate = now()->format('Y-m-d');

        return view('admin.dashboard',[
            'eventCount' => CreateEvent::count(), //Kira berapa banyak events dh created
            'organizerCount' => Organizer::count(), //Kira semua organizers yg dah registered
            'organizers' => Organizer::latest()->paginate(10),
            'events' => CreateEvent::latest()->paginate(10),

            'finishedEventsCount' => CreateEvent::where('date', '<', $currentDate)->count(),
            'upcomingEventsCount' => CreateEvent::where('date', '>=', $currentDate)->count()
        ]);
    }
}

?>
