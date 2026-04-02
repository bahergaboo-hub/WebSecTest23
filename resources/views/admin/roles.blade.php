<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Roles & Permissions</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @foreach($roles as $role => $permissions)
                <div class="mb-6">
                    <h3 class="text-lg font-bold capitalize text-gray-800 mb-2">{{ $role }}</h3>
                    <ul class="list-disc ml-6">
                        @foreach($permissions as $permission)
                            <li class="text-gray-600">{{ $permission }}</li>
                        @endforeach
                    </ul>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>