<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoriesController extends Controller
{
    public function index()
    {
        return view('categories.index.index');
    }

    public function search(Request $request)
    {
        $categories = Category::query()
            ->withCount('items')
            ->when(
                $request->filled('kode'),
                fn ($q) => $q->where('kode', 'LIKE', '%' . $request->kode . '%')
            )
            ->when(
                $request->filled('nama'),
                fn ($q) => $q->where('nama', 'LIKE', '%' . $request->nama . '%')
            )
            ->orderBy('kode')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $categories,
        ]);
    }

    public function create()
    {
        return view('categories.form.index', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validateCategory($request));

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

    public function update(Request $request, Category $category)
    {
        $category->update($this->validateCategory($request, $category));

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

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('categories', 'kode')->ignore($category)],
            'nama' => ['required', 'string', 'max:255'],
        ]);
    }
}
