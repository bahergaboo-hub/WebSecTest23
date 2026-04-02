<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
                @endif

                @if(auth()->user()->isAdmin() || auth()->user()->isEmployee())
                    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Add Product</a>
                @endif

                <table class="w-full mt-4 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">Name</th>
                            <th class="p-2 border">Description</th>
                            <th class="p-2 border">Price</th>
                            <th class="p-2 border">Stock</th>
                            <th class="p-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="p-2 border">{{ $product->name }}</td>
                            <td class="p-2 border">{{ $product->description }}</td>
                            <td class="p-2 border">${{ $product->price }}</td>
                            <td class="p-2 border">{{ $product->quantity }}</td>
                            <td class="p-2 border">
                                @if(auth()->user()->isCustomer())
                                    <form action="{{ route('products.buy', $product) }}" method="POST">
                                        @csrf
                                        <button class="bg-green-500 text-white px-3 py-1 rounded">Buy</button>
                                    </form>
                                @endif

                                @if(auth()->user()->isAdmin() || auth()->user()->isEmployee())
                                    <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>