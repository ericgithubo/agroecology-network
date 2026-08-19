@extends('layouts.admin')

@section('title', 'Gallery')

@section('page-title', 'Gallery')

@section('content')
<div class="max-w-6xl mx-auto">
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6 mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Gallery</h2>
            <p class="text-slate-500 mt-1">Photos and media items</p>
        </div>
        <form method="POST" action="{{ route('admin.gallery.store') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 items-center">
            @csrf
            <input type="text" name="title" placeholder="Image title" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <input type="url" name="image_url" placeholder="Image URL" class="border border-slate-200 rounded-lg px-3 py-2" required>
            <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">Add Image</button>
        </form>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        @forelse ($galleryItems as $item)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <img src="{{ $item->image_url ?: 'https://placehold.co/600x400/EBF7ED/166534?text=Agroecology' }}" alt="{{ $item->title }}" class="h-48 w-full object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800">{{ $item->title }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $item->description ?: 'Community story' }}</p>
                    <div class="mt-3 flex gap-3 text-sm">
                        <details>
                            <summary class="cursor-pointer text-slate-600 hover:text-slate-900">Edit</summary>
                            <form method="POST" action="{{ route('admin.gallery.update', $item) }}" class="absolute z-10 mt-2 w-72 rounded-lg border bg-white p-4 shadow-lg">
                                @csrf
                                @method('PUT')
                                <input name="title" value="{{ $item->title }}" class="mb-2 w-full rounded border px-2 py-1" required>
                                <input type="url" name="image_url" value="{{ $item->image_url }}" class="mb-2 w-full rounded border px-2 py-1" required>
                                <textarea name="description" class="mb-2 w-full rounded border px-2 py-1">{{ $item->description }}</textarea>
                                <button class="rounded bg-green-700 px-3 py-2 text-white">Save</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this gallery item?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-dashed border-slate-300 p-8 text-slate-500">
                No gallery items uploaded yet.
            </div>
        @endforelse
    </div>
</div>
@endsection
