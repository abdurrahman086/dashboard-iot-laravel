<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $category->name }}
            </h2>
            <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to Categories</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $category->slug }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $category->description ?? 'N/A' }}</dd>
                    </div>
                </dl>

                @if($category->devices->isNotEmpty())
                    <h3 class="mt-8 text-lg font-medium text-gray-900">Devices in this Category</h3>
                    <ul class="mt-4 space-y-2">
                        @foreach($category->devices as $device)
                            <li class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                <span class="text-sm font-medium text-gray-900">{{ $device->name }}</span>
                                <span class="text-sm text-gray-500">{{ ucfirst($device->type) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
