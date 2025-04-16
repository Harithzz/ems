<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\CreateEvent;
use App\Http\Controllers\Controller;

class ReportController extends Controller{

    public function index(): View
    {
        $events = CreateEvent::with('organizer')->latest()->get();

        return view('admin.report', compact('events'));
    }

    public function show($id): View
    {
        $events = CreateEvent::with('organizer')->findOrFail($id);

        return view('admin.report', compact('event'));
    }

}


?>
