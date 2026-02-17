@extends('layouts.app')
@section('title', 'User Management')
@section('subtitle', $users->count() . ' users')

@section('header-actions')
<button onclick="document.getElementById('user-form').classList.toggle('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-4 rounded-lg transition text-sm">+ Add User</button>
@endsection

@section('content')
<form id="user-form" method="POST" action="{{ route('admin.users.store') }}" class="hidden bg-white rounded-xl border border-slate-200 p-6 mb-6">
    @csrf
    <h3 class="font-semibold text-slate-900 mb-4">Create User</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Name</label>
            <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Email</label>
            <input type="email" name="email" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Role</label>
            <select name="role" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                <option value="clinic">Clinic User</option>
                <option value="super_admin">Super Admin</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Assign to Clinic</label>
            <select name="clinic_id" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm">
                <option value="">None (Admin only)</option>
                @foreach($clinics as $clinic)
                    <option value="{{ $clinic->id }}">{{ $clinic->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="mt-4 bg-teal-600 hover:bg-teal-700 text-white font-medium py-2 px-6 rounded-lg text-sm">Create User</button>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50">
            <tr>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Name</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Email</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Role</th>
                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase">Clinic</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $user)
            <tr class="hover:bg-slate-50/50">
                <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $user->email }}</td>
                <td class="px-6 py-4"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : 'bg-teal-100 text-teal-700' }}">{{ $user->role === 'super_admin' ? 'Super Admin' : 'Clinic' }}</span></td>
                <td class="px-6 py-4 text-sm text-slate-500">{{ $user->clinic?->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
