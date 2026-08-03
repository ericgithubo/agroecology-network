@extends('layouts.admin')

@section('title', 'Upload Media')

@section('page-title', 'Upload Media')

@section('content')

<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-8">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h2 class="text-3xl font-bold">
                Upload Image
            </h2>

            <p class="text-gray-500 mt-2">
                Upload images to the Media Library for use in posts, news, resources and events.
            </p>

        </div>

        <a
            href="{{ route('media.index') }}"
            class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-lg">

            ← Back to Library

        </a>

    </div>

    @if(session('success'))

        <div class="mb-6 bg-green-100 border border-green-300 text-green-700 rounded-lg p-4">

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 rounded-lg p-5">

            <ul class="list-disc ml-5">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('media.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="mb-6">

            <label class="block font-semibold mb-2">

                Select Image

            </label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full border rounded-lg px-4 py-3"
                required>

            <p class="text-sm text-gray-500 mt-2">

                Supported formats:
                JPG, JPEG, PNG and WEBP.
                Maximum size: 4MB.

            </p>

        </div>

        <div class="flex gap-4">

            <button
                type="submit"
                class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">

                Upload Image

            </button>

            <a
                href="{{ route('media.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-lg">

                Cancel

            </a>

        </div>

    </form>

</div>

@endsection