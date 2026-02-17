@extends('layouts.app')
@section('title', 'My Sections')
@section('subtitle', $clinic->name . ' &middot; ' . $clinic->completionPercent() . '% complete')

@section('content')
<div class="space-y-4">
    @foreach($sections as $section)
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-slate-900">{{ $section->title }}</h3>
                @if($section->description)<p class="text-xs text-slate-400 mt-0.5">{{ $section->description }}</p>@endif
            </div>
            <a href="{{ route('clinic.section.edit', $section) }}" class="text-sm text-teal-600 font-medium">Edit &rarr;</a>
        </div>
        @foreach($section->headings as $heading)
        <div class="px-6 py-3 border-b border-slate-50 last:border-0">
            <p class="text-xs font-medium text-slate-500 mb-1">{{ $heading->title }}@if($heading->is_required)<span class="text-red-400"> *</span>@endif</p>
            @if(isset($content[$heading->id]) && $content[$heading->id])
                <p class="text-sm text-slate-700">{{ Str::limit($content[$heading->id], 200) }}</p>
            @else
                <p class="text-sm text-slate-300 italic">Not filled in yet</p>
            @endif
        </div>
        @endforeach
    </div>
    @endforeach
</div>
@endsection
