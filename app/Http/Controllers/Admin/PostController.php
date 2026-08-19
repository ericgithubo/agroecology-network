<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /**
     * Display all posts.
     */
    public function index(Request $request)
    {
        $query = Post::query();

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%')
                  ->orWhere('body', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'categories' => Post::categories(),
            'statuses' => Post::statuses(),
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.posts.create', [
            'categories' => Post::categories(),
            'statuses' => Post::statuses(),
        ]);
    }

    /**
     * Store a new post.
     */
    public function store(Request $request)
    {
        $categoryValue = $request->input('category');
        $matchedCategory = collect(Post::categories())
            ->first(fn ($category) => strtolower($category) === strtolower((string) $categoryValue));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category' => ['required'],
            'status' => ['required', Rule::in(Post::statuses())],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if (!$matchedCategory) {
            return back()->withErrors([
                'category' => 'The selected category is invalid.',
            ])->withInput();
        }

        $validated['category'] = $matchedCategory;

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        $validated['user_id'] = Auth::id();

        Post::create($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post created successfully.');
    }

    /**
     * Display a single post.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show edit form.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => Post::categories(),
            'statuses' => Post::statuses(),
        ]);
    }

    /**
     * Update a post.
     */
    public function update(Request $request, Post $post)
    {
        $categoryValue = $request->input('category');
        $matchedCategory = collect(Post::categories())
            ->first(fn ($category) => strtolower($category) === strtolower((string) $categoryValue));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category' => ['required'],
            'status' => ['required', Rule::in(Post::statuses())],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if (!$matchedCategory) {
            return back()->withErrors([
                'category' => 'The selected category is invalid.',
            ])->withInput();
        }

        $validated['category'] = $matchedCategory;

        if ($request->hasFile('featured_image')) {

            if (
                $post->featured_image &&
                Storage::disk('public')->exists($post->featured_image)
            ) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post updated successfully.');
    }

    /**
     * Delete a post.
     */
    public function destroy(Post $post)
    {
        if (
            $post->featured_image &&
            Storage::disk('public')->exists($post->featured_image)
        ) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}