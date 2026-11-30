<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query()
                ->when($request->search, function ($query, $search) {
                    $query->where('category_id', 'like', "%{$search}%")
                          ->orWhere('sku', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%")
                          ->orWhere('stock', 'like', "%{$search}%")
                          ->orWhere('unit', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(8)
                ->withQueryString();
        
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'category_id' => ['required', 'exists:categories,id'],
                'sku' => ['required', 'string', 'max:30', 'unique:products,sku'],
                'name' => ['required', 'string', 'max:120'],
                'stock' => ['nullable', 'integer', 'min:0'],
                'unit' => ['required', 'string'],
                'purchase' => ['required', 'numeric', 'min:0'],
                'selling' => ['required', 'numeric', 'min:0'],
                'expired' => ['nullable', 'date'],
            ], 
            [
                'category_id.required' => 'Kategori produk wajib dipilih.',
                'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
                'sku.required' => 'Kode SKU produk wajib diisi.',
                'sku.string' => 'Kode SKU harus berupa teks.',
                'sku.max' => 'Kode SKU maksimal 30 karakter.',
                'sku.unique' => 'Kode SKU sudah terdaftar, gunakan kode lain.',
                'name.required' => 'Nama produk wajib diisi.',
                'name.string' => 'Nama produk harus berupa teks.',
                'name.max' => 'Nama produk maksimal 120 karakter.',
                'stock.integer' => 'Stok harus berupa angka bulat.',
                'stock.min' => 'Stok tidak boleh kurang dari 0.',
                'unit.required' => 'Satuan produk wajib diisi.',
                'unit.string' => 'Satuan produk harus berupa teks.',
                'purchase.required' => 'Harga beli wajib diisi.',
                'purchase.numeric' => 'Harga beli harus berupa angka.',
                'purchase.min' => 'Harga beli tidak boleh kurang dari 0.',
                'selling.required' => 'Harga jual wajib diisi.',
                'selling.numeric' => 'Harga jual harus berupa angka.',
                'selling.min' => 'Harga jual tidak boleh kurang dari 0.',
                'expired.date' => 'Format tanggal kedaluwarsa tidak valid.',
            ]
        );

        Product::firstOrCreate($validated);

        return redirect()->route('products.index');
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
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate(
            [
                'category_id' => ['required', 'exists:categories,id'],
                'sku' => ['required', 'string', 'max:30', Rule::unique('products', 'sku')->ignore($product->id)],
                'name' => ['required', 'string', 'max:120'],
                'stock' => ['nullable', 'integer', 'min:0'],
                'unit' => ['required', 'string'],
                'purchase' => ['required', 'numeric', 'min:0'],
                'selling' => ['required', 'numeric', 'min:0'],
                'expired' => ['nullable', 'date', 'after:today'],
            ], 
            [
                'category_id.required' => 'Kategori produk wajib dipilih.',
                'sku.required' => 'Kode SKU produk wajib diisi.',
                'sku.string' => 'Kode SKU harus berupa teks.',
                'sku.max' => 'Kode SKU maksimal 30 karakter.',
                'name.required' => 'Nama produk wajib diisi.',
                'name.string' => 'Nama produk harus berupa teks.',
                'name.max' => 'Nama produk maksimal 120 karakter.',
                'stock.integer' => 'Stok harus berupa angka bulat.',
                'stock.min' => 'Stok tidak boleh kurang dari 0.',
                'unit.required' => 'Satuan produk wajib diisi.',
                'unit.string' => 'Satuan produk harus berupa teks.',
                'purchase.required' => 'Harga beli wajib diisi.',
                'purchase.numeric' => 'Harga beli harus berupa angka.',
                'purchase.min' => 'Harga beli tidak boleh kurang dari 0.',
                'selling.required' => 'Harga jual wajib diisi.',
                'selling.numeric' => 'Harga jual harus berupa angka.',
                'selling.min' => 'Harga jual tidak boleh kurang dari 0.',
                'expired.date' => 'Format tanggal kedaluwarsa tidak valid.',
            ]
        );

        $product->update($validated);

        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
