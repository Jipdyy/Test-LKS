<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::query()
                ->when($request->search, function($query, $search) {
                    $query->where('code', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(8)
                ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:categories,code'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ],
        [
            'code.required' => 'Kode wajib diisi.',
            'code.string' => 'Kode wajib berupa string.',
            'code.max' => 'Kode maksimal 20 karakter.',
            'code.unique' => 'Kode sudah terdaftarkan.',
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama wajib berupa string.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'name.unique' => 'Nama sudah terdaftarkan.',
        ]
        );

        Category::firstOrCreate($validated);

        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($category->id)],
                'name' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
            ],
            [
                'code.required' => 'Kode wajib diisi.',
                'code.string' => 'Kode wajib berupa string.',
                'code.max' => 'Kode maksimal 20 karakter.',
                'code.unique' => 'Kode sudah terdaftarkan.',
                'name.required' => 'Nama wajib diisi.',
                'name.string' => 'Nama wajib berupa string.',
                'name.max' => 'Nama maksimal 100 karakter.',
                'name.unique' => 'Nama sudah terdaftarkan.',
            ]
        );

        $category->update($validated);

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}
