@extends('layouts.admin')

@section('title', 'Edit Post')

@section('page-title', 'Edit Post')

@section('content')

<div class="max-w-5xl mx-auto bg-white rounded-xl shadow p-8">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h2 class="text-3xl font-bold">
                Edit Post
            </h2>

            <p class="text-gray-500 mt-2">
                Update your content and publish changes.
            </p>

        </div>

        <a href="{{ route('posts.index') }}"
           class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-lg">

            ← Back

        </a>

    </div>

    @if ($errors->any())

        <div class="mb-6 rounded-lg border border-red-300 bg-red-100 p-5 text-red-700">

            <ul class="list-disc ml-6">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('posts.update', $post) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $post->title) }}"
                class="w-full border rounded-lg px-4 py-3"
                required>

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Summary
            </label>

            <textarea
                name="excerpt"
                rows="3"
                class="w-full border rounded-lg px-4 py-3">{{ old('excerpt', $post->excerpt) }}</textarea>

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Content
            </label>

            <textarea
                name="body"
                rows="12"
                class="w-full border rounded-lg px-4 py-3"
                required>{{ old('body', $post->body) }}</textarea>

        </div>

        <div class="grid grid-cols-2 gap-6">

            <div>

                <label class="block font-semibold mb-2">
                    Category
                </label>

                <select
                    name="category"
                    class="w-full border rounded-lg px-4 py-3"
                    required>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category }}"
                            {{ old('category', $post->category) == $category ? 'selected' : '' }}>

                            {{ ucwords(str_replace('-', ' ', $category)) }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="block font-semibold mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg px-4 py-3"
                    required>

                    @foreach($statuses as $status)

                        <option
                            value="{{ $status }}"
                            {{ old('status', $post->status) == $status ? 'selected' : '' }}>

                            {{ ucfirst($status) }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="mt-6">

            <label class="block font-semibold mb-2">
                Featured Image
            </label>

            <input
                type="file"
                name="featured_image"
                class="w-full border rounded-lg px-4 py-3">

        </div>

        @if($post->featured_image)

            <div class="mt-6">

                <label class="block font-semibold mb-3">
                    Current Image
                </label>

                <img
                    src="{{ $post->featured_image_url }}"
                    alt="{{ $post->title }}"
                    class="w-72 rounded-lg border shadow">

            </div>

        @endif

        <div class="mt-8 flex gap-4">

            <button
                type="submit"
                class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">

                Update Post

            </button>

            <a
                href="{{ route('posts.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </form>

</div>

@endsection