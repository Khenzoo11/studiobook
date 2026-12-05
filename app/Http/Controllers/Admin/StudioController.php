<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use App\Models\StudioType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudioController extends Controller
{
    public function index(Request $request)
    {
        $studios = Studio::with('studioType')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('studio_type_id'), function ($query) use ($request) {
                $query->where('studio_type_id', $request->input('studio_type_id'));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->input('status') === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->input('status') === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $studioTypes = StudioType::orderBy('name')->get();

        return view('admin.studios.index', compact('studios', 'studioTypes'));
    }

    public function create()
    {
        $studioTypes = StudioType::orderBy('name')->get();

        return view('admin.studios.create', compact('studioTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studio_type_id' => ['required', 'exists:studio_types,id'],
            'name' => ['required', 'string', 'max:150'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('studios', 'public');
        }

        Studio::create([
            'studio_type_id' => $validated['studio_type_id'],
            'name' => $validated['name'],
            'price_per_hour' => $validated['price_per_hour'],
            'capacity' => $validated['capacity'],
            'is_active' => $request->boolean('is_active', true),
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Data studio berhasil ditambahkan.');
    }

    public function edit(Studio $studio)
    {
        $studioTypes = StudioType::orderBy('name')->get();

        return view('admin.studios.edit', compact('studio', 'studioTypes'));
    }

    public function update(Request $request, Studio $studio)
    {
        $validated = $request->validate([
            'studio_type_id' => ['required', 'exists:studio_types,id'],
            'name' => ['required', 'string', 'max:150'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $studio->photo;

        if ($request->hasFile('photo')) {
            if ($studio->photo && Storage::disk('public')->exists($studio->photo)) {
                Storage::disk('public')->delete($studio->photo);
            }
            $photoPath = $request->file('photo')->store('studios', 'public');
        }

        $studio->update([
            'studio_type_id' => $validated['studio_type_id'],
            'name' => $validated['name'],
            'price_per_hour' => $validated['price_per_hour'],
            'capacity' => $validated['capacity'],
            'is_active' => $request->boolean('is_active', false),
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Data studio berhasil diperbarui.');
    }

    public function destroy(Studio $studio)
    {
        if ($studio->photo && Storage::disk('public')->exists($studio->photo)) {
            Storage::disk('public')->delete($studio->photo);
        }

        $studio->delete();

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Data studio berhasil dihapus.');
    }
}