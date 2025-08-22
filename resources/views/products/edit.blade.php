@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Name:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="border px-3 py-2 w-full">
            @error('name')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block">Age:</label>
            <input type="number" name="age" value="{{ old('age', $product->age) }}" class="border px-3 py-2 w-full">
            @error('age')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection
