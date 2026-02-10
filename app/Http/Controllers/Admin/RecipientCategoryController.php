<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecipientCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RecipientCategoryController extends Controller
{
    public function index()
    {
        $categories = RecipientCategory::withCount('recipients')->latest()->simplePaginate(10);
        return view('admin.recipient-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.recipient-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        RecipientCategory::create($validated);

        return redirect()->route('admin.recipient-categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(RecipientCategory $recipientCategory)
    {
        return view('admin.recipient-categories.edit', compact('recipientCategory'));
    }

    public function update(Request $request, RecipientCategory $recipientCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $recipientCategory->update($validated);

        return redirect()->route('admin.recipient-categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(RecipientCategory $recipientCategory)
    {
        if ($recipientCategory->recipients()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data penerima.');
        }

        $recipientCategory->delete();
        return redirect()->route('admin.recipient-categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
