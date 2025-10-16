<div>
    <h3>Livewire - CRUD</h3>
        <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-2xl shadow-md">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                📦 Product List
            </h2>
            <a href="/create-product" wire:navigate
                class="inline-flex items-center gap-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i>
                Add Product
            </a>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-700">
                        <th class="px-4 py-3 border-b">#</th>
                        <th class="px-4 py-3 border-b">Photo</th>
                        <th class="px-4 py-3 border-b">Product Name</th>
                        <th class="px-4 py-3 border-b">Price ($)</th>
                        <th class="px-4 py-3 border-b">Description</th>
                        <th class="px-4 py-3 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                    @foreach ($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">1</td>
                            <td class="px-4 py-3">
                                <img src="{{ asset('storage/'. $product->photo) }}"
                                    alt="Product" class="w-10 h-10 rounded-md object-cover">
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                            <td class="px-4 py-3">${{ $product->price }}</td>
                            <td class="px-4 py-3">{{ $product->description }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/update-product/{{ $product->id }}" wire:navigate class="text-blue-600 hover:underline">
                                        Edit
                                    </a>
                                    <button
                                        wire:click='delete({{ $product->id }})'
                                        wire:confirm='Are you want to delete this product'
                                        class="text-red-600 hover:underline">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
