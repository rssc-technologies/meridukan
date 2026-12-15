<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasicPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BasicPageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $pages = BasicPage::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.basic_pages.index', compact('pages', 'search'));
    }

    public function create(): View
    {
        return view('admin.basic_pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:basic_pages,slug'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        BasicPage::create([
            'title' => $validated['title'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title']),
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.basic-pages.index')
            ->with('success', 'Basic page created successfully.');
    }

    public function show(BasicPage $basic_page): View
    {
        return view('admin.basic_pages.show', ['page' => $basic_page]);
    }

    public function edit(BasicPage $basic_page): View
    {
        return view('admin.basic_pages.edit', ['page' => $basic_page]);
    }

    public function update(Request $request, BasicPage $basic_page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('basic_pages', 'slug')->ignore($basic_page->id)],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $basic_page->update([
            'title' => $validated['title'],
            'slug' => $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title'], $basic_page->id),
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.basic-pages.index')
            ->with('success', 'Basic page updated successfully.');
    }

    public function destroy(BasicPage $basic_page): RedirectResponse
    {
        $basic_page->delete();

        return redirect()
            ->route('admin.basic-pages.index')
            ->with('success', 'Basic page deleted successfully.');
    }

    private function resolveUniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug((string) ($slug ?: $title));
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'page';
        $newSlug = $baseSlug;
        $counter = 1;

        while (
            BasicPage::query()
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
