<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CreateEvent;
use App\Models\Organizer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class DashboardController extends Controller{

    public function dashboard()
    {
        $now = Carbon::now();

        return view('admin.dashboard',[
            'eventCount' => CreateEvent::count(), //Kira berapa banyak events dh created
            'organizerCount' => Organizer::count(), //Kira semua organizers yg dah registered
            'organizers' => Organizer::latest()->paginate(10),
            'events' => CreateEvent::latest()->paginate(10),

            'finishedEventsCount' => CreateEvent::where('end_datetime', '<', $now)->count(),
            'upcomingEventsCount' => CreateEvent::where('start_datetime', '>', $now)->count()
        ]);
    }
}

?>
