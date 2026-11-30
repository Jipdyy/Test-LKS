@extends('layout.app')

@section('title', 'Dashboard - Wonogiri Mart')
    
@section('content')
    <div class="flex items-center pb-5">
        <div>
            <p class="text-xl font-bold text-blue-800">Wonogiri Mart</p>
        </div>
    </div>
    <div class="flex flex pt-5 gap-4">
        <div>
            <a href="{{ route('categories.index') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white py-1 px-1 hover:bg-gray-300">Kategori</a>
        </div>
        <div>
            <a href="{{ route('products.index') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white py-1 px-1 hover:bg-gray-300">Produk</a>
        </div>
        <div>
            <a href="{{ route('transactions.index') }}" class="font-medium text-md rounded-md border border-gray-800 bg-white py-1 px-1 hover:bg-gray-300">Beli</a>
        </div>
    </div>
    <div class="pt-8">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-md font-medium rounded-md border border-gray-800 bg-white py-1 px-1 hover:bg-red-300 hover:text-red-800">Logout</button>
        </form>
    </div>
@endsection