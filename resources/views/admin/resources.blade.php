@extends('layouts.admin')

@section('title', 'Resources')

@section('page-title', 'Resources')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6 mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Resources</h2>
            <p class="text-slate-500 mt-1">Library and learning materials</p>
        </div>
        <form method="POST" action="{{ route('admin.resources.store') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-center">
            @csrf
            <input type="text" name="title" placeholder="Resource title" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="text" name="category" placeholder="Category" class="border border-slate-200 rounded-lg px-3 py-2">
            <input type="url" name="link" placeholder="Resource link" class="border border-slate-200 rounded-lg px-3 py-2">
            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">Add Resource</button>
        </form>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($resources as $resource)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <div class="bg-slate-100 rounded-lg p-4 text-center text-3xl mb-4">📘</div>
                <h3 class="text-lg font-semibold text-slate-800">{{ $resource->title }}</h3>
                <p class="text-sm text-slate-500 mt-2">{{ $resource->description ?: 'No description provided.' }}</p>
                <div class="mt-4 flex justify-between items-center">
                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $resource->category ?: 'General' }}</span>
                    <div class="flex gap-3 text-sm">
                        @if($resource->link)
                            <a href="{{ $resource->link }}" target="_blank" class="text-blue-600 hover:underline">View</a>
                        @endif
                        <details>
                            <summary class="cursor-pointer text-slate-600 hover:text-slate-900">Edit</summary>
                            <form method="POST" action="{{ route('admin.resources.update', $resource) }}" class="absolute z-10 mt-2 w-72 rounded-lg border bg-white p-4 shadow-lg">
                                @csrf
                                @method('PUT')
                                <input name="title" value="{{ $resource->title }}" class="mb-2 w-full rounded border px-2 py-1" required>
                                <input name="category" value="{{ $resource->category }}" class="mb-2 w-full rounded border px-2 py-1">
                                <input type="url" name="link" value="{{ $resource->link }}" class="mb-2 w-full rounded border px-2 py-1">
                                <textarea name="description" class="mb-2 w-full rounded border px-2 py-1">{{ $resource->description }}</textarea>
                                <button class="rounded bg-green-700 px-3 py-2 text-white">Save</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" onsubmit="return confirm('Delete this resource?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-dashed border-slate-300 p-8 text-slate-500">
                No resources have been added yet.
            </div>
        @endforelse
    </div>
</div>
@endsection
