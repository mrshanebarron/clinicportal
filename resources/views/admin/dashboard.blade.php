@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('subtitle', 'Overview of all clinics')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Total Clinics</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $clinics->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Active Clinics</p>
        <p class="text-2xl font-bold text-teal-600 mt-1">{{ $clinics->where('is_active', true)->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Sections</p>
        <p class="text-2xl font-bold text-purple-600 mt-1">{{ $sections->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs text-slate-500">Total Headings</p>
        <p class="text-2xl font-bold text-blue-600 mt-1">{{ $totalHeadings }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Clinics Overview -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-900">Clinics</h3>
            <a href="{{ route('admin.clinics') }}" class="text-xs text-teal-600 font-medium">View All &rarr;</a>
        </div>
        @foreach($clinics as $clinic)
        <a href="{{ route('admin.clinic', $clinic) }}" class="block px-6 py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-900">{{ $clinic->name }}</p>
                    <p class="text-xs text-slate-400">{{ $clinic->city ?? 'No location' }} &middot; {{ $clinic->users_count }} user(s)</p>
                </div>
                <div class="flex items-center gap-2">
                    @php $pct = $totalHeadings > 0 ? round(($clinic->content_count / $totalHeadings) * 100) : 0; @endphp
                    <div class="w-20 bg-slate-100 rounded-full h-2">
                        <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="text-xs text-slate-500">{{ $pct }}%</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Section Templates -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-900">Section Templates</h3>
            <a href="{{ route('admin.sections') }}" class="text-xs text-teal-600 font-medium">Manage &rarr;</a>
        </div>
        @foreach($sections as $section)
        <div class="px-6 py-3 border-b border-slate-50 last:border-0">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-900">{{ $section->title }}</p>
                    <p class="text-xs text-slate-400">{{ $section->headings_count }} heading(s)</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $section->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">{{ $section->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
