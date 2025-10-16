<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Demo Liveweire CRUD</title>
    @vite('resources/css/app.css')
</head>

<body>
    {{-- Product List --}}
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-2xl shadow-md">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                📦 Product List
            </h2>
            <a href="#"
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
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">1</td>
                        <td class="px-4 py-3">
                            <img src="https://www.lgc24.com/rean-web-admin/public/img/product/5f5aeeb4e8be7_610nwbfqasl._ac_sl1024_.jpg"
                                alt="Product" class="w-10 h-10 rounded-md object-cover">
                        </td>
                        <td class="px-4 py-3 font-medium">Laravel Livewire</td>
                        <td class="px-4 py-3">$12.00</td>
                        <td class="px-4 py-3">Powerful, dynamic, front-end UIs without leaving PHP.</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="#" class="text-blue-600 hover:underline">
                                    Edit
                                </a>
                                <button class="text-red-600 hover:underline">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- Create - Update --}}
    <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow-md mt-10">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
                🛒 <span>Livewire - CRUD</span>
            </h1>
            <a href="#"
                class="inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700 transition">
                Back
            </a>
        </div>
        <!-- Form -->
        <form class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                <input type="text" name="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter product name">
                <div>
                    @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                <input type="text" name="price" class="w-full px-4 py-2 border border-gray-300 rounded-lg
            bg-white text-gray-900 
            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0.00">
                <div>
                    @error('price') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg
            bg-white text-gray-900 
            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter description..."></textarea>
                <div>
                    @error('description') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Photo</label>
                <input type="file" name="photo" accept="image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <div class="sr-only">Uploading...</div>

                <div>
                    @error('photo') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div>
                {{-- @if ($photo)
                <img src="{{ $photo->temporaryUrl() }}" width="100">
                @endif --}}
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="flex items-center gap-x-2 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Save Product
                </button>

            </div>
        </form>
    </div>

    {{-- class UpdateProduct extends Component
    {
        use WithFileUploads;
        #[Validate('required')]
        public $name = '';
        #[Validate('required|numeric')]
        public $price = '';
        #[Validate('required')]
        public $description = '';
        #[Validate('image|max:1024')]
        public $photo;
        
        public $product;
        public function mount(Product $product) {
            $this->product = $product;
            $this->name = $product->name;
            $this->price = $product->price;
            $this->description = $product->description;
        }
        public function save() {
            $this->validate();
            $product = Product::find($this->product->id);
            $product->name = $this->name;
            $product->price = $this->price;
            $product->description = $this->description;

            if ($this->photo) {
                // If a new photo is uploaded, delete the old one from storage
                if ($this->product->photo && Storage::disk('public')->exists($this->product->photo)) {
                    Storage::disk('public')->delete($this->product->photo);
                }
                // Store the new photo in 'storage/app/public/photos'
                $product->photo = $this->photo->store('photos', 'public');
            }

            $product->save();
            $this->reset();
            $this->redirect('/', navigate: true);
        }
        public function render()
        {
            return view('livewire.update-product');
        }
    } --}}

        {{-- public function delete(Product $product)
    {
        // Check and delete old photo from storage
        if ($product->photo && Storage::disk('public')->exists($product->photo)) {
            Storage::disk('public')->delete($product->photo);
        }

        // Delete product record from database
        $product->delete();

        // Optional: Show message or refresh table
        session()->flash('success', 'Product deleted successfully.');
    } --}}

    {{-- class CreateProduct extends Component
    {
        use WithFileUploads;

        #[Validate('required')]
        public $name = '';
        #[Validate('required|numeric')]
        public $price = '';
        #[Validate('required')]
        public $description = '';
        #[Validate('image|max:1024')]
        public $photo;

        public function save() {
            $this->validate();

            $product = new Product;
            $product->name = $this->name;
            $product->price = $this->price;
            $product->description = $this->description;
            $product->photo = $this->photo->store('photos', 'public');
            $product->save();

            $this->reset();
            $this->redirect('/', navigate: true);
        }
        public function render()
        {
            return view('livewire.create-product');
        }
    } --}}
</body>

</html>