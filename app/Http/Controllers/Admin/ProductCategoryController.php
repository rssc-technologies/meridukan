<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categories = ProductCategory::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.product_categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('admin.product_categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_categories,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:product_categories,slug'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in([ProductCategory::STATUS_ACTIVE, ProductCategory::STATUS_INACTIVE])],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('product-categories', 'public')
            : null;

        ProductCategory::create([
            'name' => $validated['name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name']),
            'image_path' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Product category created successfully.');
    }

    public function show(ProductCategory $product_category): View
    {
        return view('admin.product_categories.show', ['category' => $product_category]);
    }

    public function edit(ProductCategory $product_category): View
    {
        return view('admin.product_categories.edit', ['category' => $product_category]);
    }

    public function update(Request $request, ProductCategory $product_category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('product_categories', 'name')->ignore($product_category->id)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('product_categories', 'slug')->ignore($product_category->id)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in([ProductCategory::STATUS_ACTIVE, ProductCategory::STATUS_INACTIVE])],
        ]);

        $oldImagePath = $product_category->image_path;
        $newImagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('product-categories', 'public');
        }

        $product_category->update([
            'name' => $validated['name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name'], $product_category->id),
            'image_path' => $newImagePath,
            'status' => $validated['status'],
        ]);

        if ($request->hasFile('image') && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Product category updated successfully.');
    }

    public function destroy(ProductCategory $product_category): RedirectResponse
    {
        try {
            $imagePath = $product_category->image_path;
            $product_category->delete();

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()
                ->route('admin.product-categories.index')
                ->with('success', 'Product category deleted successfully.');
        } catch (QueryException) {
            return redirect()
                ->route('admin.product-categories.index')
                ->with('error', 'This category is linked to other records and cannot be deleted.');
        }
    }

    private function resolveUniqueSlug(?string $slug, string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug((string) ($slug ?: $name));
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'category';
        $newSlug = $baseSlug;
        $counter = 1;

        while (
            ProductCategory::query()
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
