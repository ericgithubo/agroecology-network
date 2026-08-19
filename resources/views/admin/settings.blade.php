@extends('layouts.admin')

@section('title', 'Settings')

@section('page-title', 'Settings')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
    @endif

    <h2 class="text-2xl font-bold text-slate-800">Settings</h2>
    <p class="text-slate-500 mt-1">General website configuration</p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Site Name</label>
            <input type="text" name="site_name" value="{{ old('site_name', $siteName) }}" class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Support Email</label>
            <input type="email" name="support_email" value="{{ old('support_email', $supportEmail) }}" class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Footer Text</label>
            <textarea name="footer_text" rows="4" class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('footer_text', $footerText) }}</textarea>
        </div>

        <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">Save Settings</button>
    </form>
</div>
@endsection
