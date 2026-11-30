@extends('layout.app')

@section('title', 'Transaksi - Wonogiri Mart')

@section('content')
    <div class="flex flex-col gap-3.5">
        <div>
            <p class="text-2xl font-bold pb-7">Transaksi</p>
        </div>

        <div class="flex items-center gap-2 pb-3">
            <a href="{{ route('dashboard') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white px-2.5 py-1 hover:bg-gray-300">
                Dashboard
            </a>
        </div>

        <div class="flex items-center gap-2 pb-3">
            <a href="{{ route('transactions.create') }}" class="rounded-md border border-gray-800 bg-white px-2.5 py-1 font-medium hover:bg-gray-400">
                Beli Produk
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
                        <th class="pr-20 text-left">Harga Jual</th>
                        <th class="pr-20 text-left">Kadaluwarsa</th>
                        <th class="pl-10 text-left">Beli Produk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-0.5 py-3 font-medium text-gray-900">{{ $product->category?->name ?? '-' }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->sku }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->stock }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->unit }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">Rp. {{ number_format($product->selling, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $product->expired ?? '-' }}</td>

                            @php
                                $isExpired = $product->expired && \Carbon\Carbon::parse($product->expired)->endOfDay()->isPast();
                            @endphp
                            <td class="py-3 px-4 font-medium text-gray-900">
                                @if ($isExpired)
                                    <span class="text-rose-600 font-semibold px-7">Kadaluarsa</span>
                                @elseif ($product->stock > 0)
                                    <form method="POST" action="{{ route('transactions.store') }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <input
                                            id="qty-{{ $product->id }}"
                                            type="number"
                                            name="qty"
                                            min="1"
                                            max="{{ $product->stock }}"
                                            value="{{ old('qty', 1) }}"
                                            required
                                            class="w-20 px-2 py-1 border border-gray-300 rounded text-gray-900"
                                        >

                                        <button
                                            type="submit"
                                            class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer"
                                        >
                                            Beli
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 pl-10">Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-4 text-center text-gray-500">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($products->hasPages())
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

        <div class="pt-8 items-center">
            <table>
                <thead>
                    <tr>
                        <th class="pr-20 text-left">SKU</th>
                        <th class="pr-20 text-left">Nama Produk</th>
                        <th class="pr-20 text-left">Total Produk</th>
                        <th class="pr-20 text-left">Unit</th>
                        <th class="pr-20 text-left">Total Harga</th>
                        <th class="pl-12 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $productName = $transaction->product_name ?? $transaction->product?->name ?? '-';
                        @endphp
                        <tr>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $transaction->product?->sku ?? '-' }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $productName }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $transaction->qty }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $transaction->product?->unit ?? '-' }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">Rp. {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a
                                        href="{{ route('transactions.edit', $transaction) }}"
                                        class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-blue-600 hover:bg-gray-300"
                                        title="Edit Transaksi"
                                    >
                                        ubah
                                    </a>

                                    <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline" onsubmit="return confirm('Yakin mau menghapus transaksi {{ addslashes($productName) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-rose-600 hover:bg-gray-300"
                                            title="Hapus Transaksi"
                                        >
                                            hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-gray-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection