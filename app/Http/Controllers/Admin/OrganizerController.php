<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Organizer;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class OrganizerController extends Controller
{
    public function index()
    {
        $organizers = Organizer::latest()->paginate(10);
        return view('admin.organizer', compact('organizers'));
    }

    public function OrganizerForm(): View
    {
        return view('admin.organizer_register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:organizers',
            'email' => 'required|email|unique:organizers',
            'password' => 'required|string|min:6',
            'jabatan' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        //Handle image upload
        $imagePath = null;
        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('organizer_profiles', 'public');
        }

        Organizer::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'jabatan' => $request->jabatan,
            'image' => $imagePath
        ]);

        return redirect()->route('organizer.register')->with('success', 'Organizer registered successfully');
    }

    public function show(string $id): View
    {
        $organizershow = Organizer::findOrFail($id);

        return view('admin.organizer_view', compact('organizershow'));
    }

    public function edit(string $id): View
    {
        $organizeredit = Organizer::findOrFail($id);

        return view('admin.organizer_edit', compact('organizeredit'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $organizer = Organizer::findOrFail($id);

        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:organizers,username,'.$id,
            'email' => 'required|email|unique:organizers,email,'.$id,
            'jabatan' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('organizer_profiles', 'public');
            $validateData['image'] = $imagePath;
        }

        $organizer->update($validateData);

        return redirect()->route('organizerlists')->with('success', 'Organizer updated successfully.');
    }

    public function delete($id): RedirectResponse
    {
        $organizer = Organizer::findOrFail($id);

        // Delete the image if it exists
        if ($organizer->image) {
            Storage::disk('public')->delete($organizer->image);
        }

        $organizer->delete();

        return redirect()->route('organizerlists')->with('success', 'Organizer deleted successfully.');

    }
}
