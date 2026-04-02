<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <p class="text-gray-900">Welcome, {{ auth()->user()->name }}!</p>
                <p class="text-gray-900">Role: {{ auth()->user()->role }}</p>

                @if(auth()->user()->isCustomer())
                    <p class="text-gray-900 mt-2">Credit: ${{ auth()->user()->credit }}</p>
                @endif

                <div class="mt-4 flex gap-4">
                    <a href="{{ route('products.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Products</a>

                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('purchases.index') }}" class="bg-green-500 text-white px-4 py-2 rounded">My Purchases</a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->isEmployee())
                        <a href="{{ route('customers.index') }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Customers</a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="bg-red-500 text-white px-4 py-2 rounded">Admin Panel</a>
                        <a href="{{ route('admin.roles') }}" class="bg-purple-500 text-white px-4 py-2 rounded">Roles</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>