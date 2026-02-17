<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Section;
use App\Models\Heading;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $clinics = Clinic::withCount('content', 'users')->get();
            $totalHeadings = Heading::count();
            $sections = Section::withCount('headings')->orderBy('sort_order')->get();
            return view('admin.dashboard', compact('clinics', 'totalHeadings', 'sections'));
        }

        $clinic = $user->clinic;
        $sections = Section::with('headings')->where('is_active', true)->orderBy('sort_order')->get();
        $content = $clinic->content()->pluck('content', 'heading_id');
        $totalHeadings = Heading::count();
        $filledCount = $clinic->content()->whereNotNull('content')->where('content', '!=', '')->count();

        return view('clinic.dashboard', compact('clinic', 'sections', 'content', 'totalHeadings', 'filledCount'));
    }
}
