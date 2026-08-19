@extends('layouts.admin')

@section('title', 'Events')

@section('page-title', 'Events')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6 mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Events</h2>
            <p class="text-slate-500 mt-1">Upcoming and past agroecology events</p>
        </div>
        <form method="POST" action="{{ route('admin.events.store') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 items-center">
            @csrf
            <input type="text" name="title" placeholder="Event title" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="date" name="event_date" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="text" name="location" placeholder="Location" class="border border-slate-200 rounded-lg px-3 py-2">
            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">Add Event</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($events as $event)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">{{ $event->title }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ \Illuminate\Support\Facades\Date::parse($event->event_date)->format('d M Y') }} • {{ $event->location ?: 'Location TBD' }}</p>
                    @if($event->description)
                        <p class="text-sm text-slate-600 mt-2">{{ $event->description }}</p>
                    @endif
                </div>
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Scheduled</span>
                <div class="ml-4 flex gap-3 text-sm">
                    <details>
                        <summary class="cursor-pointer text-slate-600 hover:text-slate-900">Edit</summary>
                        <form method="POST" action="{{ route('admin.events.update', $event) }}" class="absolute z-10 mt-2 w-72 rounded-lg border bg-white p-4 shadow-lg">
                            @csrf
                            @method('PUT')
                            <input name="title" value="{{ $event->title }}" class="mb-2 w-full rounded border px-2 py-1" required>
                            <input type="date" name="event_date" value="{{ $event->event_date }}" class="mb-2 w-full rounded border px-2 py-1" required>
                            <input name="location" value="{{ $event->location }}" class="mb-2 w-full rounded border px-2 py-1">
                            <textarea name="description" class="mb-2 w-full rounded border px-2 py-1">{{ $event->description }}</textarea>
                            <button class="rounded bg-green-700 px-3 py-2 text-white">Save</button>
                        </form>
                    </details>
                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-dashed border-slate-300 p-8 text-slate-500">
                No events have been created yet.
            </div>
        @endforelse
    </div>
</div>
@endsection
