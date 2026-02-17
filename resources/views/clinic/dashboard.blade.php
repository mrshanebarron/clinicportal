@extends('layouts.app')
@section('title', $clinic->name)
@section('subtitle', 'Your clinic portal')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Completion</p>
        <div class="flex items-center gap-3 mt-2">
            <div class="flex-1 bg-slate-100 rounded-full h-3">
                <div class="bg-teal-500 h-3 rounded-full transition-all" style="width: {{ $totalHeadings > 0 ? round(($filledCount / $totalHeadings) * 100) : 0 }}%"></div>
            </div>
            <span class="text-lg font-bold text-slate-900">{{ $totalHeadings > 0 ? round(($filledCount / $totalHeadings) * 100) : 0 }}%</span>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Sections</p>
        <p class="text-2xl font-bold text-teal-600 mt-1">{{ $sections->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Fields Filled</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $filledCount }} / {{ $totalHeadings }}</p>
    </div>
</div>

<div class="space-y-4">
    <h3 class="font-semibold text-slate-900">Your Sections</h3>
    @foreach($sections as $section)
    <a href="{{ route('clinic.section.edit', $section) }}" class="block bg-white rounded-xl border border-slate-200 p-5 hover:border-teal-300 hover:shadow-sm transition">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="font-medium text-slate-900">{{ $section->title }}</h4>
                @if($section->description)<p class="text-xs text-slate-400 mt-0.5">{{ $section->description }}</p>@endif
                <p class="text-xs text-slate-500 mt-2">{{ $section->headings->count() }} fields</p>
            </div>
            @php
                $sectionFilled = $section->headings->filter(fn($h) => isset($content[$h->id]) && $content[$h->id])->count();
                $sectionTotal = $section->headings->count();
                $sectionPct = $sectionTotal > 0 ? round(($sectionFilled / $sectionTotal) * 100) : 0;
            @endphp
            <div class="flex items-center gap-3">
                <div class="w-24 bg-slate-100 rounded-full h-2">
                    <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $sectionPct }}%"></div>
                </div>
                <span class="text-sm font-medium {{ $sectionPct === 100 ? 'text-green-600' : 'text-slate-500' }}">{{ $sectionPct }}%</span>
                <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>
    </a>
    @endforeach
</div>
@endsection
