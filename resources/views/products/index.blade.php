    @if(session('success delete'))
        <div class="bg-red-200 text-red-800 p-3 rounded mb-4">
            {{ session('success delete') }}
        </div>
    @endif
    
      {{-- EDIT SUCCESS NOTIFICATION --}}
    
    @if(session('success edit'))
        <div class="bg-blue-200 text-blue-800 p-3 rounded mb-4">
            {{ session('success edit') }}
        </div>
    @endif

<h1 class="text-2xl font-bold mb-4">Product List</h1>

<table class="table-auto w-full border mt-4">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Age</th>
            <th class="border px-4 py-2">Created At</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr>
                <td class="border px-4 py-2">{{ $product->id }}</td>
                <td class="border px-4 py-2">{{ $product->name }}</td>
                <td class="border px-4 py-2">{{ $product->age }}</td>
                <td class="border px-4 py-2">{{ $product->created_at }}</td>
                <td class="border px-4 py-2">
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                        <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded ml-2">Edit</a>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="border px-4 py-2 text-center">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
