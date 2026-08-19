<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceItem;
use Illuminate\Http\Request;

class ResourceItemController extends Controller
{
    public function index()
    {
        return view('admin.resources', [
            'resources' => ResourceItem::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'link' => ['nullable', 'url'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        ResourceItem::create($validated);

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource created successfully.');
    }

    public function update(Request $request, ResourceItem $resource)
    {
        $resource->update($this->validated($request));

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource updated successfully.');
    }

    public function destroy(ResourceItem $resource)
    {
        $resource->delete();

        return redirect()->route('admin.resources.index')
            ->with('success', 'Resource deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'link' => ['nullable', 'url'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
