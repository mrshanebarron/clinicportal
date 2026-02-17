@extends('layouts.app')
@section('title', 'Section Templates')
@section('subtitle', 'Predefined structure all clinics fill in')

@section('content')
<div class="space-y-4">
    @forelse($sections as $section)
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 bg-teal-100 text-teal-700 rounded-lg text-sm font-bold">{{ $section->sort_order }}</span>
                <div>
                    <h3 class="font-semibold text-slate-900">{{ $section->title }}</h3>
                    @if($section->description)<p class="text-xs text-slate-400">{{ $section->description }}</p>@endif
                </div>
            </div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $section->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $section->is_active ? 'Active' : 'Inactive' }}</span>
        </div>
        @foreach($section->headings as $heading)
        <div class="px-6 py-3 border-b border-slate-50 last:border-0 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-900">{{ $heading->title }}@if($heading->is_required)<span class="text-red-400 text-xs ml-1">Required</span>@endif</p>
                @if($heading->help_text)<p class="text-xs text-slate-400">{{ $heading->help_text }}</p>@endif
            </div>
            <span class="text-xs text-slate-400 capitalize">{{ str_replace('_', ' ', $heading->field_type) }}</span>
        </div>
        @endforeach
    </div>
    @empty
    <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-sm text-slate-400">No sections defined yet.</div>
    @endforelse
</div>
@endsection
