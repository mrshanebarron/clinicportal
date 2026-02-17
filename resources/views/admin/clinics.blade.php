@extends('layouts.app')
@section('title', 'All Clinics')
@section('subtitle', $clinics->count() . ' registered clinics')

@section('header-actions')
<a href="{{ route('admin.clinics.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded-lg transition text-sm">+ Add Clinic</a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Clinic</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">City</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Users</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Completion</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Status</th>
                <th class="text-right px-6 py-3 text-xs font-medium text-slate-500 uppercase"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($clinics as $clinic)
            <tr class="hover:bg-slate-50/50">
                <td class="px-6 py-4">
                    <p class="text-sm font-medium text-slate-900">{{ $clinic->name }}</p>
                    <p class="text-xs text-slate-400">{{ $clinic->email ?? '' }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $clinic->city ?? '-' }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $clinic->users_count }}</td>
                <td class="px-6 py-4">
                    @php $pct = $totalHeadings > 0 ? round(($clinic->content_count / $totalHeadings) * 100) : 0; @endphp
                    <div class="flex items-center gap-2">
                        <div class="w-24 bg-slate-100 rounded-full h-2">
                            <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-xs text-slate-500">{{ $pct }}%</span>
                    </div>
                </td>
                <td class="px-6 py-4"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $clinic->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $clinic->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td class="px-6 py-4 text-right"><a href="{{ route('admin.clinic', $clinic) }}" class="text-sm text-teal-600 hover:text-teal-700 font-medium">View &rarr;</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">No clinics registered yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
