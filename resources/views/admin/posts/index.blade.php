@extends('layouts.admin')

@section('title', 'Posts')

@section('page-title', 'Content Management')

@section('content')

<div class="flex items-center justify-between mb-8">

    <div>

        <h1 class="text-3xl font-bold">
            Posts
        </h1>

        <p class="text-gray-500 mt-2">
            Manage blogs, news, publications, resources and events.
        </p>

    </div>

    <a
        href="{{ route('posts.create') }}"
        class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">

        + New Post

    </a>

</div>


<form
    method="GET"
    action="{{ route('posts.index') }}"
    class="bg-white rounded-xl shadow p-6 mb-8">

    <div class="grid md:grid-cols-4 gap-4">

        <div>

            <label class="block mb-2 font-semibold">

                Search

            </label>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search posts..."
                class="w-full border rounded-lg px-4 py-3">

        </div>

        <div>

            <label class="block mb-2 font-semibold">

                Category

            </label>

            <select
                name="category"
                class="w-full border rounded-lg px-4 py-3">

                <option value="">All Categories</option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category }}"
                        {{ request('category') == $category ? 'selected' : '' }}>

                        {{ ucwords(str_replace('-', ' ', $category)) }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <label class="block mb-2 font-semibold">

                Status

            </label>

            <select
                name="status"
                class="w-full border rounded-lg px-4 py-3">

                <option value="">All Statuses</option>

                @foreach($statuses as $status)

                    <option
                        value="{{ $status }}"
                        {{ request('status') == $status ? 'selected' : '' }}>

                        {{ ucfirst($status) }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="flex items-end gap-3">

            <button
                class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">

                Filter

            </button>

            <a
                href="{{ route('posts.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-lg">

                Reset

            </a>

        </div>

    </div>

</form>


@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4 mb-6">

    {{ session('success') }}

</div>

@endif


<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-gray-100">

<tr>

<th class="p-4 w-24">Image</th>

<th class="p-4 text-left">Title</th>

<th class="p-4">Category</th>

<th class="p-4">Status</th>

<th class="p-4">Published</th>

<th class="p-4 text-right">Actions</th>

</tr>

</thead>

<tbody>

@forelse($posts as $post)

<tr class="border-t hover:bg-gray-50">

<td class="p-4">

@if($post->featured_image)

<img
src="{{ $post->featured_image_url }}"
class="w-20 h-16 rounded object-cover">

@else

<div class="w-20 h-16 rounded bg-gray-200 flex items-center justify-center text-gray-500">

No Image

</div>

@endif

</td>

<td class="p-4">

<div class="font-semibold">

{{ $post->title }}

</div>

<div class="text-sm text-gray-500">

{{ Str::limit($post->excerpt,60) }}

</div>

</td>

<td class="p-4">

<span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">

{{ $post->category_label }}

</span>

</td>

<td class="p-4">

@if($post->status=="published")

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

Published

</span>

@else

<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

Draft

</span>

@endif

</td>

<td class="p-4 text-sm text-gray-500">

{{ optional($post->published_at)->format('d M Y') ?? '-' }}

</td>

<td class="p-4">

<div class="flex justify-end gap-2">

<a
href="{{ route('posts.edit',$post) }}"
class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">

Edit

</a>

<form
action="{{ route('posts.destroy',$post) }}"
method="POST"
onsubmit="return confirm('Delete this post?')">

@csrf
@method('DELETE')

<button
class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

Delete

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td
colspan="6"
class="text-center p-12 text-gray-500">

No posts found.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-8">

{{ $posts->links() }}

</div>

@endsection