<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicPortal - Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-teal-900 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-teal-500/30">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white">ClinicPortal</h1>
            <p class="text-teal-300 text-sm mt-1">Healthcare Clinic Management System</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-lg font-semibold text-slate-900 mb-6">Sign in to your account</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition">
                </div>
                <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-2.5 px-4 rounded-lg transition shadow-sm">Sign In</button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100">
                <p class="text-xs font-medium text-slate-500 mb-3">Demo Accounts</p>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between bg-slate-50 px-3 py-2 rounded-lg">
                        <span class="text-slate-600"><strong>Admin:</strong> admin@clinicportal.se</span>
                        <span class="text-slate-400">demo123</span>
                    </div>
                    <div class="flex justify-between bg-slate-50 px-3 py-2 rounded-lg">
                        <span class="text-slate-600"><strong>Clinic:</strong> info@solna-health.se</span>
                        <span class="text-slate-400">demo123</span>
                    </div>
                    <div class="flex justify-between bg-slate-50 px-3 py-2 rounded-lg">
                        <span class="text-slate-600"><strong>Clinic:</strong> info@uppsala-care.se</span>
                        <span class="text-slate-400">demo123</span>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-teal-400 text-xs mt-6">Multi-Tenant &middot; Role-Based Access &middot; Sweden</p>
    </div>
</body>
</html>
