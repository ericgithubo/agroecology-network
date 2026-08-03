<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Display all uploaded media.
     */
    public function index()
    {
        $media = Media::latest()->paginate(20);

        return view('admin.media.index', compact('media'));
    }

    /**
     * Show upload form.
     */
    public function create()
    {
        return view('admin.media.create');
    }

    /**
     * Store uploaded image.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = $request->file('image')->store('media', 'public');

        Media::create([
            'filename' => basename($path),
            'path' => $path,
            'mime_type' => $request->file('image')->getMimeType(),
            'size' => $request->file('image')->getSize(),
        ]);

        return redirect()
            ->route('media.index')
            ->with('success', 'Image uploaded successfully.');
    }

    /**
     * Display one image.
     */
    public function show(Media $medium)
    {
        return redirect()->route('media.index');
    }

    /**
     * Edit page (not used).
     */
    public function edit(Media $medium)
    {
        return redirect()->route('media.index');
    }

    /**
     * Update (not used).
     */
    public function update(Request $request, Media $medium)
    {
        return redirect()->route('media.index');
    }

    /**
     * Delete an image.
     */
    public function destroy(Media $medium)
    {
        if (
            $medium->path &&
            Storage::disk('public')->exists($medium->path)
        ) {
            Storage::disk('public')->delete($medium->path);
        }

        $medium->delete();

        return redirect()
            ->route('media.index')
            ->with('success', 'Image deleted successfully.');
    }
}