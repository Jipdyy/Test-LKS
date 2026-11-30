@extends('layout.app')

@section('title', 'Tambah Produk - Wonogiri Mart')

@section('content')
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <h1 class="text-xl font-semibold text-blue-800 pb-8">Tambah Produk</h1>

        <div class="grid grid-cols-2 gap-6 items-start">
            <div class="space-y-4">
                <div>
                    <label for="category_id" class="block text-lg font-medium text-gray-700 mb-1">
                        Kategori
                    </label>
                    <select id="category_id" name="category_id" required class="bg-white border border-gray-300 rounded-md px-2 py-1 text-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pb-2">
                    <label for="sku" class="block text-lg font-medium text-gray-700 mb-1">
                        SKU Produk
                    </label>
                    <input
                        type="text"
                        id="sku"
                        name="sku"
                        value="{{ old('sku', $product->sku) }}"
                        required
                        class="px-2 py-1 border border-gray-300 rounded-md shadow-sm"
                        placeholder="Masukkan sku produk..."
                    >
                    @error('sku')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-lg font-medium text-gray-700 mb-1">
                        Nama Barang
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        required
                        class="w-50 p-1 rounded-md border border-gray-300 shadow-sm"
                        placeholder="Masukkan nama produk..."
                    >
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pb-2">
                    <label for="stock" class="block text-lg font-medium text-gray-700 mb-1">
                        Stok
                    </label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', $product->stock) }}"
                        min="0"
                        step="1"
                        required
                        class="px-2 py-1 border border-gray-300 rounded-md shadow-sm"
                        placeholder="Masukkan stok..."
                    >
                    @error('stock')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pb-2">
                    <label for="unit" class="block text-lg font-medium text-gray-700 mb-1">
                        Unit Produk
                    </label>
                    <input
                        type="text"
                        id="unit"
                        name="unit"
                        value="{{ old('unit', $product->unit) }}"
                        min="0"
                        step="1"
                        required
                        class="px-2 py-1 border border-gray-300 rounded-md shadow-sm"
                        placeholder="Masukkan unit produk..."
                    >
                    @error('unit')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <div class="pb-2">
                    <label for="purchase" class="block text-lg font-medium text-gray-700 mb-1">
                        Harga Beli
                    </label>
                    <input
                        type="number"
                        id="purchase"
                        name="purchase"
                        value="{{ old('purchase', $product->purchase) }}"
                        min="0"
                        step="1"
                        required
                        class="px-2 py-1 border border-gray-300 rounded-md shadow-sm"
                        placeholder="Masukkan harga beli produk..."
                    >
                    @error('purchase')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pb-2">
                    <label for="selling" class="block text-lg font-medium text-gray-700 mb-1">
                        Harga Jual
                    </label>
                    <input
                        type="number"
                        id="selling"
                        name="selling"
                        value="{{ old('selling', $product->selling) }}"
                        min="0"
                        step="1"
                        required
                        class="px-2 py-1 border border-gray-300 rounded-md shadow-sm"
                        placeholder="Masukkan harga jual produk..."
                    >
                    @error('selling')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="expired" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tanggal Kedaluwarsa
                    </label>
                    <input
                        type="date"
                        id="expired"
                        name="expired"
                        value="{{ old('expired', isset($product->expired) ? \Carbon\Carbon::parse($product->expired)->format('Y-m-d') : '') }}"
                        class="rounded-lg border px-3.5 py-2.5 text-sm text-gray-800 shadow-xs focus:outline-none focus:ring-2 transition @error('expired') border-red-500 focus:border-red-500 focus:ring-red-200 @else border-gray-300 focus:border-blue-500 focus:ring-blue-200 @enderror"
                    >
                    @error('expired')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 mt-4">
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                        Simpan
                    </button>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                        Batal
                    </a>
                </div>
            </div>
        </div>

    </form>
@endsection