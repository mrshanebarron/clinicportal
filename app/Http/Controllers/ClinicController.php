<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Section;
use App\Models\Heading;
use App\Models\ClinicContent;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function sections()
    {
        $clinic = auth()->user()->clinic;
        $sections = Section::with('headings')->where('is_active', true)->orderBy('sort_order')->get();
        $content = $clinic->content()->pluck('content', 'heading_id');
        return view('clinic.sections', compact('clinic', 'sections', 'content'));
    }

    public function editSection(Section $section)
    {
        $clinic = auth()->user()->clinic;
        $headings = $section->headings()->orderBy('sort_order')->get();
        $content = $clinic->content()->whereIn('heading_id', $headings->pluck('id'))->pluck('content', 'heading_id');
        return view('clinic.edit-section', compact('clinic', 'section', 'headings', 'content'));
    }

    public function saveSection(Request $request, Section $section)
    {
        $clinic = auth()->user()->clinic;
        $headings = $section->headings;

        foreach ($headings as $heading) {
            $value = $request->input('heading_' . $heading->id);
            ClinicContent::updateOrCreate(
                ['clinic_id' => $clinic->id, 'heading_id' => $heading->id],
                ['content' => $value, 'last_edited_by' => auth()->id()]
            );
        }

        return redirect()->route('clinic.sections')->with('success', 'Content saved successfully.');
    }
}
