@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow-md p-6">
        <p class="text-sm text-gray-500 uppercase">Total Posts</p>
        <h2 class="text-4xl font-bold text-green-700 mt-2">
            {{ $posts->count() }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <p class="text-sm text-gray-500 uppercase">Published</p>
        <h2 class="text-4xl font-bold text-blue-600 mt-2">
            {{ $posts->where('status','published')->count() }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <p class="text-sm text-gray-500 uppercase">Drafts</p>
        <h2 class="text-4xl font-bold text-orange-500 mt-2">
            {{ $posts->where('status','draft')->count() }}
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <p class="text-sm text-gray-500 uppercase">Categories</p>
        <h2 class="text-4xl font-bold text-purple-600 mt-2">
            {{ $posts->pluck('category')->unique()->count() }}
        </h2>
    </div>

</div>


<div class="bg-white rounded-xl shadow-md">

    <div class="flex justify-between items-center border-b p-6">

        <div>
            <h2 class="text-2xl font-bold">
                Recent Posts
            </h2>

            <p class="text-gray-500 mt-1">
                Manage all content published on the Agroecology Network website.
            </p>
        </div>

        <a href="{{ route('posts.create') }}"
           class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">

            + Create New Post

        </a>

    </div>


    @if(session('success'))

        <div class="m-6 rounded-lg bg-green-100 border border-green-300 text-green-700 p-4">

            {{ session('success') }}

        </div>

    @endif


    @if($posts->count())

    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="text-left px-6 py-4">
                        Title
                    </th>

                    <th class="text-left px-6 py-4">
                        Category
                    </th>

                    <th class="text-left px-6 py-4">
                        Status
                    </th>

                    <th class="text-left px-6 py-4">
                        Published
                    </th>

                    <th class="text-right px-6 py-4">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

            @foreach($posts as $post)

                <tr class="border-t">

                    <td class="px-6 py-4">

                        <div class="font-semibold">

                            {{ $post->title }}

                        </div>

                        @if($post->excerpt)

                            <div class="text-sm text-gray-500 mt-1">

                                {{ Str::limit($post->excerpt,80) }}

                            </div>

                        @endif

                    </td>

                    <td class="px-6 py-4">

                        <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">

                            {{ $post->category }}

                        </span>

                    </td>

                    <td class="px-6 py-4">

                        @if($post->status=='published')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                Published

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                                Draft

                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4 text-gray-600">

                        {{ optional($post->published_at)->format('d M Y') ?? '-' }}

                    </td>

                    <td class="px-6 py-4 text-right">

                        <a href="{{ route('posts.edit',$post) }}"
                           class="text-blue-600 hover:underline mr-4">

                            Edit

                        </a>

                        <form action="{{ route('posts.destroy',$post) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete this post?')"
                                class="text-red-600 hover:underline">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    @else

        <div class="p-12 text-center">

            <h3 class="text-xl font-semibold text-gray-700">

                No posts available

            </h3>

            <p class="text-gray-500 mt-2">

                Start building your Agroecology Network content by creating your first post.

            </p>

            <a href="{{ route('posts.create') }}"
               class="inline-block mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg">

                Create First Post

            </a>

        </div>

    @endif

</div>

@endsection