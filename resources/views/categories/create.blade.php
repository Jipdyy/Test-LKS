@extends('layout.app')

@section('title', 'Tambah Kategori - Wonogiri Mart')

@section('content')
    <div>
        <form action="{{ route('categories.store') }}" method="POST" class="flex flex-col">
            @csrf

            <div class="pb-2">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Kode Kategori
                </label>
                <input 
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan kode kategori..."
                >
                @error('code')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Nama Kategori
                </label>
                <input 
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan nama kategori..."
                >
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Deskripsi Kategori
                </label>
                <textarea
                    type="text"
                    id="description"
                    name="description"
                    class="rounded-lg border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 shadow-sm transition"
                    placeholder="Masukkan deskripsi kategori..."
                >
                    {{ old('description') }}
                </textarea>
                @error('description')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2 mt-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-500 hover:bg-blue-900 rounded-md">
                    Simpan
                </button>
                <a href="{{ route('categories.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection