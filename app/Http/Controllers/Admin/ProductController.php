<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->with(['category:id,name', 'shopkeeper:id,name,shop_name'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('product_name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhereHas('category', function ($categoryQuery) use ($search): void {
                            $categoryQuery->where('name', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('shopkeeper', function ($shopkeeperQuery) use ($search): void {
                            $shopkeeperQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('shop_name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => ProductCategory::query()->orderBy('name')->get(['id', 'name']),
            'shopkeepers' => User::query()
                ->where('user_type', User::TYPE_SHOPKEEPER)
                ->where('account_status', User::STATUS_ACTIVE)
                ->orderBy('shop_name')
                ->orderBy('name')
                ->get(['id', 'name', 'shop_name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => ['required', 'integer', 'exists:product_categories,id'],
            'shopkeeper_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('user_type', User::TYPE_SHOPKEEPER)),
            ],
            'product_name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'product_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'product_price' => ['nullable', 'numeric', 'min:0'],
            'product_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE])],
        ]);

        $imagePath = $request->hasFile('product_image')
            ? $request->file('product_image')->store('products', 'public')
            : null;

        Product::create([
            'product_category_id' => (int) $validated['product_category_id'],
            'shopkeeper_id' => (int) $validated['shopkeeper_id'],
            'product_name' => $validated['product_name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['product_name']),
            'product_image' => $imagePath,
            'product_price' => $validated['product_price'] ?? null,
            'product_stock' => (int) $validated['product_stock'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category:id,name', 'shopkeeper:id,name,shop_name']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::query()->orderBy('name')->get(['id', 'name']),
            'shopkeepers' => User::query()
                ->where('user_type', User::TYPE_SHOPKEEPER)
                ->orderBy('shop_name')
                ->orderBy('name')
                ->get(['id', 'name', 'shop_name']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => ['required', 'integer', 'exists:product_categories,id'],
            'shopkeeper_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('user_type', User::TYPE_SHOPKEEPER)),
            ],
            'product_name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product->id)],
            'product_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'product_price' => ['nullable', 'numeric', 'min:0'],
            'product_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE])],
        ]);

        $oldImagePath = $product->product_image;
        $newImagePath = $oldImagePath;

        if ($request->hasFile('product_image')) {
            $newImagePath = $request->file('product_image')->store('products', 'public');
        }

        $product->update([
            'product_category_id' => (int) $validated['product_category_id'],
            'shopkeeper_id' => (int) $validated['shopkeeper_id'],
            'product_name' => $validated['product_name'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['product_name'], $product->id),
            'product_image' => $newImagePath,
            'product_price' => $validated['product_price'] ?? null,
            'product_stock' => (int) $validated['product_stock'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        if ($request->hasFile('product_image') && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePath = $product->product_image;
        $product->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function resolveUniqueSlug(?string $slug, string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug((string) ($slug ?: $name));
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'product';
        $newSlug = $baseSlug;
        $counter = 1;

        while (
            Product::query()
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
