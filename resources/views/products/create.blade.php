<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    @vite('resources/css/app.css')
</head>
<body class="p-6">

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" class="border p-2 w-full rounded" required autocomplete="off">
            @error('name')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Age</label>
            <input type="number" name="age" class="border p-2 w-full rounded" required>
            @error('age')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Save
        </button>
    </form>
</body>
</html>
