<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryFilterRequest;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    public function index()
    {
        return view('categories.index.index');
    }

    public function search(CategoryFilterRequest $request)
    {
        $filters = $request->validated();

        $query = Category::query()
            ->withCount('items')
            ->when(
                filled($filters['kode'] ?? null),
                fn ($q) => $q->where('kode', 'LIKE', '%' . $filters['kode'] . '%')
            )
            ->when(
                filled($filters['nama'] ?? null),
                fn ($q) => $q->where('nama', 'LIKE', '%' . $filters['nama'] . '%')
            );

        return $this->dataTable($request, $query, Category::count(), ['kode', 'nama', 'items_count']);
    }

    public function create()
    {
        return view('categories.form.index', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return redirect()->route('categories.show', $category)->with('status', 'Kategori berhasil dibuat.');
    }

    public function show(Category $category)
    {
        $this->loadItems($category);

        return view('categories.single.index', compact('category'));
    }

    public function pdf(Category $category)
    {
        $this->loadItems($category);
        $printedAt = now('Asia/Jakarta');
        $filename = 'kategori-' . (Str::slug($category->kode) ?: $category->id) . '.pdf';

        return Pdf::loadView('categories.pdf', compact('category', 'printedAt'))
            ->setPaper('a4')
            ->download($filename);
    }

    public function edit(Category $category)
    {
        return view('categories.form.index', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.show', $category)->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    private function loadItems(Category $category): void
    {
        $category->load(['items' => fn ($q) => $q->orderBy('kode')]);
    }
}
