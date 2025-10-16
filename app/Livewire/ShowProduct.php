<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class ShowProduct extends Component
{

    public function delete(Product $product)
    {
        // Check and delete old photo from storage
        if ($product->photo && Storage::disk('public')->exists($product->photo)) {
            Storage::disk('public')->delete($product->photo);
        }

        // Delete product record from database
        $product->delete();

        // Optional: Show message or refresh table
        session()->flash('success', 'Product deleted successfully.');
    }

    public function render()
    {
        return view('livewire.show-product', [
            'products' => Product::latest()->get(),
        ]);
    }
}
