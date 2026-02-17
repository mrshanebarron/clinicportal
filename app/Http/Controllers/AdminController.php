<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Section;
use App\Models\Heading;
use App\Models\ClinicContent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function clinics()
    {
        $clinics = Clinic::withCount('content', 'users')->get();
        $totalHeadings = Heading::count();
        return view('admin.clinics', compact('clinics', 'totalHeadings'));
    }

    public function createClinic()
    {
        return view('admin.create-clinic');
    }

    public function storeClinic(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'org_number' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        Clinic::create($validated);

        return redirect()->route('admin.clinics')->with('success', 'Clinic created.');
    }

    public function viewClinic(Clinic $clinic)
    {
        $sections = Section::with('headings')->where('is_active', true)->orderBy('sort_order')->get();
        $content = $clinic->content()->pluck('content', 'heading_id');
        $users = $clinic->users;
        return view('admin.view-clinic', compact('clinic', 'sections', 'content', 'users'));
    }

    public function editClinicSection(Clinic $clinic, Section $section)
    {
        $headings = $section->headings()->orderBy('sort_order')->get();
        $content = $clinic->content()->whereIn('heading_id', $headings->pluck('id'))->pluck('content', 'heading_id');
        return view('admin.edit-clinic-section', compact('clinic', 'section', 'headings', 'content'));
    }

    public function saveClinicSection(Request $request, Clinic $clinic, Section $section)
    {
        $headings = $section->headings;

        foreach ($headings as $heading) {
            $value = $request->input('heading_' . $heading->id);
            ClinicContent::updateOrCreate(
                ['clinic_id' => $clinic->id, 'heading_id' => $heading->id],
                ['content' => $value, 'last_edited_by' => auth()->id()]
            );
        }

        return redirect()->route('admin.clinic', $clinic)->with('success', 'Content updated.');
    }

    public function users()
    {
        $users = User::with('clinic')->get();
        $clinics = Clinic::all();
        return view('admin.users', compact('users', 'clinics'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:super_admin,clinic',
            'clinic_id' => 'nullable|exists:clinics,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('demo123'),
            'role' => $validated['role'],
            'clinic_id' => $validated['clinic_id'],
        ]);

        return redirect()->route('admin.users')->with('success', 'User created.');
    }

    public function sections()
    {
        $sections = Section::with('headings')->orderBy('sort_order')->get();
        return view('admin.sections', compact('sections'));
    }
}
