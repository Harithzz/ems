<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\CreateEvent;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index(): View
    {
        $allEvents = CreateEvent::with(['organizer', 'activities'])->latest()->get();
        return view('admin.report', compact('allEvents'));
    }

    public function show($id): View
    {
        $allEvents = CreateEvent::with(['organizer', 'activities'])->latest()->get();
        $selectedEvent = CreateEvent::with(['organizer', 'activities'])->findOrFail($id);

        return view('admin.report', compact('selectedEvent', 'allEvents'));
    }
}
