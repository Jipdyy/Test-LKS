@extends('layout.app')

@section('title', 'Produk - Wonogiri Mart')

@section('content')
    <div class="flex flex-col gap-3.5">
        <div>
            <p class="text-2xl font-bold pb-7">Produk</p>
        </div>

        <div class="flex items-center gap-2 pb-3">
            <a href="{{ route('dashboard') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white px-2.5 py-1 hover:bg-gray-300">
                Dashboard
            </a>
            <a href="{{ route('products.create') }}" class="rounded-md border border-gray-800 bg-white px-2.5 py-1 font-medium hover:bg-gray-400">
                Tambah Produk
            </a>
        </div>

        <div class="w-fit bg-white rounded-lg border border-gray-200">
            <form action="{{ route('products.index') }}" method="GET" class="p-1.5 flex items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari produk..."
                    class="w-40 sm:w-48 text-xs sm:text-sm bg-gray-50 border border-gray-300 rounded-md px-2.5 py-1.5 focus:outline-none focus:border-gray-400"
                >

                <button
                    type="submit"
                    class="text-gray-800 bg-white border border-gray-400 hover:bg-gray-100 font-medium rounded-md text-xs sm:text-sm px-2.5 py-1.5"
                >
                    Cari
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="text-xs text-gray-500 hover:text-gray-700 px-1.5 py-1"
                >
                    Reset
                </a>
            </form>
        </div>

        <div>
            <table>
                <thead>
                    <tr>
                        <th class="pr-20 text-left">Kategori</th>
                        <th class="pr-20 text-left">SKU</th>
                        <th class="pr-20 text-left">Nama</th>
                        <th class="pr-20 text-left">Stok</th>
                        <th class="pr-20 text-left">Unit</th>
                        <th class="pr-20 text-left">Harga Beli</th>
                        <th class="pr-20 text-left">Harga Jual</th>
                        <th class="pr-20 text-left">Kadaluwarsa</th>
                        <th class="pl-12 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="px-0.5 py-3 font-medium text-gray-900">{{ $product->category?->name ?? '-' }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->sku }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->stock }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->unit }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">Rp. {{ number_format($product->purchase, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">Rp. {{ number_format($product->selling, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->expired ?? '-' }}</td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-blue-600 hover:bg-gray-300"
                                        title="Edit Produk"
                                    >
                                        ubah
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin mau menghapus data {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-rose-600 hover:bg-gray-300"
                                            title="Hapus Produk"
                                        >
                                            hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection