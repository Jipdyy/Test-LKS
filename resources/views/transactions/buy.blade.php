@extends('layout.app')

@section('title', 'Form Pembelian')

@section('content')
    <h1 class="text-2xl font-bold pb-7 text-blue-700">Form Pembelian</h1>

    @if ($errors->any())
        <ul style="color: red; margin-top: 12px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" style="margin-top: 16px;">
        @csrf

        @if ($selectedProduct)
            <input type="hidden" name="product_id" value="{{ $selectedProduct->id }}">

            <p><strong>Nama Barang:</strong> {{ $selectedProduct->name }}</p>
            <p><strong>Harga Satuan:</strong> Rp {{ number_format($selectedProduct->selling, 0, ',', '.') }}</p>
            <p><strong>Stok Tersedia:</strong> {{ $selectedProduct->stock }}</p>
        @else
            <div>
                <label for="product_id">Pilih Barang</label><br>
                <select id="product_id" name="product_id" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                            {{ $product->name }} (Rp {{ number_format($product->selling, 0, ',', '.') }} | Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <br>
        @endif

        <div>
            <label for="qty">Jumlah Barang</label><br>
            <input
                id="qty"
                type="number"
                name="qty"
                min="1"
                @if ($selectedProduct) max="{{ $selectedProduct->stock }}" @endif
                value="{{ old('qty', 1) }}"
                required
            >
        </div>

        <br>
        <div class="flex items-center gap-2 mt-4">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                Simpan
            </button>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                Batal
            </a>
        </div>
    </form>
@endsection