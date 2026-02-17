@extends('layouts.app')
@section('title', 'Edit: ' . $section->title)
@section('subtitle', $clinic->name)

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.clinic.section.save', [$clinic, $section]) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
        @csrf
        @foreach($headings as $heading)
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">{{ $heading->title }}@if($heading->is_required)<span class="text-red-400"> *</span>@endif</label>
            @if($heading->help_text)<p class="text-xs text-slate-400 mb-2">{{ $heading->help_text }}</p>@endif
            @if($heading->field_type === 'text')
                <input type="text" name="heading_{{ $heading->id }}" value="{{ $content[$heading->id] ?? '' }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 outline-none" {{ $heading->is_required ? 'required' : '' }}>
            @else
                <textarea name="heading_{{ $heading->id }}" rows="4" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 outline-none" {{ $heading->is_required ? 'required' : '' }}>{{ $content[$heading->id] ?? '' }}</textarea>
            @endif
        </div>
        @endforeach
        <div class="flex gap-3">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-6 rounded-lg transition text-sm">Save Changes</button>
            <a href="{{ route('admin.clinic', $clinic) }}" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-medium py-2 px-6 rounded-lg transition text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection
