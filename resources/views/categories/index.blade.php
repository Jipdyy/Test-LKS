@extends('layout.app')

@section('title', 'Kategori - Wonogiri Mart')

@section('content')
    <div class="w-full mx-auto flex flex-col gap-3">
        <div>
            <p class="text-md font-medium">Kategori</p>
        </div>

        <div>
            <a href="{{ route('dashboard') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white py-1 px-1 hover:bg-gray-300">Dashboard</a>
        </div>

        <div>
            <a href="{{ route('categories.create') }}">Tambah Kategori</a>
        </div>

        <div class="w-fit bg-white rounded-lg border border-gray-200">
            <form action="{{ route('categories.index') }}" method="GET" class="p-1.5 flex items-center gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kategori..."
                    class="w-40 sm:w-48 text-xs sm:text-sm bg-gray-50 border border-gray-300 rounded-md px-2.5 py-1.5 focus:outline-none focus:border-gray-400"
                >

                <button
                    type="submit"
                    class="text-gray-800 bg-white border border-gray-400 hover:bg-gray-100 font-medium rounded-md text-xs sm:text-sm px-2.5 py-1.5"
                >
                    Cari
                </button>

                @if (request('search'))
                    <a
                        href="{{ route('categories.index') }}"
                        class="text-xs text-gray-500 hover:text-gray-700 px-1.5 py-1"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div>
            <table>
                <thead>
                    <th class="pr-8">Kode</th>
                    <th class="pr-8">Nama</th>
                    <th class="pr-8">Deskripsi</th>
                    <th>Aksi</th>
                </thead>
                <tbody>
                    @foreach ($categories as $category) 
                        <tr>
                            <td class="py-3 px-4 font-medium text-gray-900">
                                {{ $category->code }}
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900">
                                {{ $category->name }}
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900">
                                {{ $category->description ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-blue-600 hover:bg-gray-300"
                                        title="Edit Kategori"
                                    >
                                        <a href="{{ route('categories.edit', $category) }}">
                                            ubah
                                        </a>
                                    </button>
                                    
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="p-1.5 rounded-lg text-gray-500 bg-gray-100 hover:text-rose-600 hover:bg-gray-300"
                                            title="Hapus Kategori"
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