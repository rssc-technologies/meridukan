<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopCategory;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShopCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categories = ShopCategory::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.shop_categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('admin.shop_categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shop_categories,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:shop_categories,slug'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
        
            $filename = time() . '_' . uniqid() . '.' . $file->extension();
        
            $file->move(public_path('shop-categories'), $filename);
        
            $imagePath = 'shop-categories/' . $filename;
        }

        ShopCategory::create([
            'name' => $validated['name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name']),
            'image_path' => $imagePath,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.shop-categories.index')
            ->with('success', 'Shop category created successfully.');
    }

    public function show(ShopCategory $shop_category): View
    {
        return view('admin.shop_categories.show', ['category' => $shop_category]);
    }

    public function edit(ShopCategory $shop_category): View
    {
        return view('admin.shop_categories.edit', ['category' => $shop_category]);
    }

    public function update(Request $request, ShopCategory $shop_category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('shop_categories', 'name')->ignore($shop_category->id)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('shop_categories', 'slug')->ignore($shop_category->id)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldImagePath = $shop_category->image_path;
        $newImagePath = $oldImagePath;

        if ($request->hasFile('image')) {

            if ($oldImagePath && file_exists(public_path($oldImagePath))) {
                unlink(public_path($oldImagePath));
            }
        
            $file = $request->file('image');
        
            $filename = time() . '_' . uniqid() . '.' . $file->extension();
        
            $file->move(public_path('shop-categories'), $filename);
        
            $newImagePath = 'shop-categories/' . $filename;
        }

        $shop_category->update([
            'name' => $validated['name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name'], $shop_category->id),
            'image_path' => $newImagePath,
            'is_active' => (bool) $validated['is_active'],
        ]);

        // if ($request->hasFile('image') && $oldImagePath) {
        //     Storage::disk('public')->delete($oldImagePath);
        // }

        return redirect()
            ->route('admin.shop-categories.index')
            ->with('success', 'Shop category updated successfully.');
    }

    public function destroy(ShopCategory $shop_category): RedirectResponse
    {
        try {
            $imagePath = $shop_category->image_path;
            $shop_category->delete();

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()
                ->route('admin.shop-categories.index')
                ->with('success', 'Shop category deleted successfully.');
        } catch (QueryException) {
            return redirect()
                ->route('admin.shop-categories.index')
                ->with('error', 'This category is linked to shopkeepers and cannot be deleted.');
        }
    }

    private function resolveUniqueSlug(?string $slug, string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug((string) ($slug ?: $name));
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'shop-category';
        $newSlug = $baseSlug;
        $counter = 1;

        while (
            ShopCategory::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $newSlug)
                ->exists()
        ) {
            $newSlug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $newSlug;
    }
}
