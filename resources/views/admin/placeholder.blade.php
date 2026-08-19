@extends('layouts.admin')

@section('title', $title ?? 'Section')

@section('page-title', $title ?? 'Section')

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md p-10 text-center">
        <div class="text-5xl mb-4">{{ $icon ?? '📌' }}</div>
        <h2 class="text-3xl font-bold text-slate-800">{{ $title ?? 'Section' }}</h2>
        <p class="mt-4 text-slate-600">
            This section is ready for future implementation. You can connect it to a controller, form, or model when you are ready.
        </p>
        <a href="/admin/dashboard" class="inline-block mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">
            Back to Dashboard
        </a>
    </div>
@endsection
