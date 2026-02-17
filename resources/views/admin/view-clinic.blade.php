@extends('layouts.app')
@section('title', $clinic->name)
@section('subtitle', ($clinic->city ?? 'No location') . ' &middot; ' . $clinic->completionPercent() . '% complete')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Sections & Content -->
        @foreach($sections as $section)
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-slate-900">{{ $section->title }}</h3>
                    @if($section->description)<p class="text-xs text-slate-400 mt-0.5">{{ $section->description }}</p>@endif
                </div>
                <a href="{{ route('admin.clinic.section.edit', [$clinic, $section]) }}" class="text-sm text-teal-600 font-medium">Edit &rarr;</a>
            </div>
            @foreach($section->headings as $heading)
            <div class="px-6 py-3 border-b border-slate-50 last:border-0">
                <p class="text-xs font-medium text-slate-500 mb-1">{{ $heading->title }}@if($heading->is_required)<span class="text-red-400"> *</span>@endif</p>
                @if(isset($content[$heading->id]) && $content[$heading->id])
                    <p class="text-sm text-slate-700">{{ $content[$heading->id] }}</p>
                @else
                    <p class="text-sm text-slate-300 italic">Not filled in</p>
                @endif
            </div>
            @endforeach
        </div>
        @endforeach
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-900 mb-3">Clinic Details</h3>
            <div class="space-y-2 text-sm">
                @if($clinic->org_number)<div><p class="text-slate-500">Org. Number</p><p class="font-medium text-slate-900">{{ $clinic->org_number }}</p></div>@endif
                @if($clinic->email)<div><p class="text-slate-500">Email</p><p class="font-medium text-slate-900">{{ $clinic->email }}</p></div>@endif
                @if($clinic->phone)<div><p class="text-slate-500">Phone</p><p class="font-medium text-slate-900">{{ $clinic->phone }}</p></div>@endif
                @if($clinic->address)<div><p class="text-slate-500">Address</p><p class="font-medium text-slate-900">{{ $clinic->address }}</p></div>@endif
                @if($clinic->city)<div><p class="text-slate-500">City</p><p class="font-medium text-slate-900">{{ $clinic->city }}</p></div>@endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h3 class="font-semibold text-slate-900 mb-3">Clinic Users ({{ $users->count() }})</h3>
            @forelse($users as $user)
            <div class="py-2 border-b border-slate-50 last:border-0">
                <p class="text-sm font-medium text-slate-900">{{ $user->name }}</p>
                <p class="text-xs text-slate-400">{{ $user->email }}</p>
            </div>
            @empty
            <p class="text-sm text-slate-400">No users assigned.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
